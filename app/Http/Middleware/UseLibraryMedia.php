<?php

namespace App\Http\Middleware;

use App\Services\MediaLibrary;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * "Choose from library" on any admin upload field: the form sends
 *   media_pick_field[] = the file input's name (document, cover, prouct_multiple_image[], prouct_multiple_image[3] ...)
 *   media_pick_path[]  = a library path (upload/banner/x.jpg)
 * and this turns each pick into an uploaded file for that input, as if it had been uploaded again.
 * Every existing admin controller then works unchanged (validation, dimension checks, moving the file).
 * The picked file is copied first, so the original in the library is never moved or deleted.
 * A real upload in the same field wins over a pick.
 */
class UseLibraryMedia
{
    public function handle(Request $request, Closure $next)
    {
        $fields = (array) $request->input('media_pick_field', []);
        $paths = (array) $request->input('media_pick_path', []);
        if (!$fields || !$request->isMethod('post')) {
            return $next($request);
        }

        $library = app(MediaLibrary::class);
        $temps = [];
        foreach ($fields as $i => $field) {
            if (!isset($paths[$i]) || !preg_match('/^([A-Za-z0-9_\-]+)(?:\[(\d*)\])?$/', (string) $field, $m)) continue;
            [$name, $index] = [$m[1], $m[2] ?? null]; // index null: "document"; "": "images[]"; "3": "images[3]"

            // copy from the server, or download from S3 when the file was moved there
            $tmp = $library->copyToTemp((string) $paths[$i]);
            if (!$tmp) continue;
            $temps[] = $tmp;
            $file = new UploadedFile($tmp, basename((string) $paths[$i]), mime_content_type($tmp) ?: null, null, true);

            $current = $request->files->get($name);
            if ($index === null) {
                if (!$current) $request->files->set($name, $file);
            } else {
                $list = is_array($current) ? $current : [];
                if ($index === '') {
                    $list[] = $file;
                } elseif (empty($list[$index])) {
                    $list[$index] = $file;
                }
                $request->files->set($name, $list);
            }
        }

        // Earlier middleware may already have read the request (e.g. $request->all()), which caches the
        // file list; clear it so $request->file()/hasFile()/validation see the picked files.
        if ($temps) {
            (function () { $this->convertedFiles = null; })->call($request);
        }

        try {
            return $next($request);
        } finally {
            foreach ($temps as $tmp) if (is_file($tmp)) @unlink($tmp); // copies the controller did not move
        }
    }
}
