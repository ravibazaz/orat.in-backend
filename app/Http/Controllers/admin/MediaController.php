<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Admin → Media Library: every uploaded file in one place, used / unused, alt text, upload. */
class MediaController extends Controller
{
    public const ALT_CACHE_KEY = 'media_alt_map';

    public function __construct(private MediaLibrary $library) {}

    private function filtered(Request $request)
    {
        $query = Media::query();
        if ($folder = $request->input('folder')) $query->where('folder', $folder);
        if ($request->input('usage') === 'used') $query->where('used', true);
        if ($request->input('usage') === 'unused') $query->where('used', false);
        if ($request->input('alt') === 'missing') $query->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''));
        $type = $request->input('type');
        if ($type === 'image') $query->where('mime', 'like', 'image/%');
        if ($type === 'pdf') $query->where('mime', 'application/pdf');
        if ($type === 'video') $query->where('mime', 'like', 'video/%');
        if ($q = trim((string) $request->input('q'))) {
            $query->where(fn ($w) => $w->where('filename', 'like', "%$q%")->orWhere('alt', 'like', "%$q%"));
        }
        return $query->orderByDesc('file_modified_at')->orderByDesc('id');
    }

    public function index(Request $request)
    {
        $this->library->sync(); // picks up files uploaded through any admin form since last visit
        if (Media::whereNull('usage_checked_at')->exists()) $this->library->scanUsage();

        return view('admin.pages.media.index', [
            'title' => 'Media Library',
            'media' => $this->filtered($request)->paginate(48)->withQueryString(),
            'unusedInFilter' => $this->filtered($request)->where('used', false)->count(),
            'folders' => Media::select('folder')->distinct()->orderBy('folder')->pluck('folder'),
            'stats' => [
                'total' => Media::count(),
                'used' => Media::where('used', true)->count(),
                'unused' => Media::where('used', false)->count(),
                'noAlt' => Media::where('mime', 'like', 'image/%')->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count(),
                'checked' => Media::max('usage_checked_at'),
            ],
        ]);
    }

    /** JSON list for the "Choose from library" window on upload fields. */
    public function picker(Request $request)
    {
        $this->library->sync();
        $page = $this->filtered($request)->paginate(30);
        return response()->json([
            'data' => $page->getCollection()->map(fn (Media $m) => [
                'id' => $m->id,
                'path' => $m->path,
                'url' => $m->url(),
                'filename' => $m->filename,
                'alt' => $m->alt,
                'is_image' => $m->isImage(),
                'size' => $m->sizeLabel(),
                'dimensions' => $m->width ? "{$m->width}×{$m->height}" : null,
                'folder' => Media::folderLabel($m->folder),
                'used' => $m->used,
            ])->values(),
            'page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
            'total' => $page->total(),
            'folders' => Media::select('folder')->distinct()->orderBy('folder')->pluck('folder')
                ->map(fn ($f) => ['value' => $f, 'label' => Media::folderLabel($f)]),
        ]);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:20',
            'files.*' => 'file|max:20480|mimes:' . implode(',', MediaLibrary::UPLOAD_EXTENSIONS),
        ], ['files.*.mimes' => 'Allowed: ' . implode(', ', MediaLibrary::UPLOAD_EXTENSIONS) . '.', 'files.*.max' => 'Max 20 MB per file.']);

        $saved = [];
        foreach ($request->file('files') as $file) {
            $m = $this->library->store($file);
            if ($alt = trim((string) $request->input('alt'))) $m->update(['alt' => $alt]);
            $saved[] = ['id' => $m->id, 'path' => $m->path, 'url' => $m->url(), 'filename' => $m->filename, 'is_image' => $m->isImage()];
        }
        Cache::forget(self::ALT_CACHE_KEY);

        if ($request->expectsJson()) return response()->json(['data' => $saved]);
        return redirect('admin/media')->with('success', count($saved) . ' file(s) uploaded.');
    }

    public function rescan()
    {
        [$added, $removed] = $this->library->sync();
        [$used, $unused] = $this->library->scanUsage();
        return redirect()->back()->with('success', "Checked all files: $used used, $unused unused ($added new, $removed removed since last check).");
    }

    /**
     * Permanently delete unused files (folder + database). Either the ticked files (ids[]) or every
     * unused file matching the current filters (all_unused=1). Used files are never deleted.
     */
    public function destroy(Request $request)
    {
        if ($request->boolean('all_unused')) {
            $ids = $this->filtered($request)->where('used', false)->pluck('id')->all();
        } else {
            $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
        }
        if (!$ids) {
            return redirect()->back()->withErrors(['ids' => 'Select at least one unused file to delete.']);
        }

        $result = $this->library->deleteUnused($ids);
        Cache::forget(self::ALT_CACHE_KEY);
        \Log::info('Media library: deleted unused files', [
            'admin_id' => optional($request->user())->id,
            'count' => $result['deleted'],
            'files' => $result['files'],
        ]);

        $freed = $result['freed'] >= 1048576 ? round($result['freed'] / 1048576, 1) . ' MB' : round($result['freed'] / 1024) . ' KB';
        $msg = "Deleted {$result['deleted']} unused file(s) from the folders and the database ($freed freed).";
        if ($result['skipped_used']) {
            $msg .= " {$result['skipped_used']} skipped because they are now used.";
        }
        return redirect()->back()->with('success', $msg);
    }

    public function updateAlt(Request $request, Media $media)
    {
        $data = $request->validate(['alt' => 'nullable|string|max:500']);
        $media->update(['alt' => trim((string) ($data['alt'] ?? '')) ?: null]);
        Cache::forget(self::ALT_CACHE_KEY);
        return response()->json(['success' => true, 'alt' => $media->alt]);
    }
}
