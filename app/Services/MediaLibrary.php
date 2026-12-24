<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Media library: keeps the `media` table in step with the upload folders, finds which files are
 * used anywhere in the database, and stores new library uploads.
 */
class MediaLibrary
{
    /** Folders (relative to public/) that hold uploaded media. */
    public const ROOTS = ['upload', 'uploads'];

    /** Where files uploaded from the library itself go. */
    public const LIBRARY_FOLDER = 'upload/media';

    /** File types listed in the library (and accepted for library uploads, except csv). */
    public const EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'avif', 'pdf', 'csv', 'mp4', 'webm', 'mov'];
    public const UPLOAD_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'pdf', 'mp4', 'webm'];

    /** Tables never searched for references (framework/internal). */
    private const SKIP_TABLES = [
        'media', 'migrations', 'sessions', 'password_resets', 'password_reset_tokens', 'failed_jobs', 'jobs',
        'job_batches', 'personal_access_tokens', 'cache', 'cache_locks', 'app_settings',
        'oauth_access_tokens', 'oauth_auth_codes', 'oauth_clients', 'oauth_personal_access_clients', 'oauth_refresh_tokens',
    ];

    private string $public;

    public function __construct(?string $publicPath = null)
    {
        $this->public = rtrim($publicPath ?? public_path(), '/\\');
    }

    /** Add rows for new files, refresh changed ones, drop rows whose file is gone. Returns [added, removed]. */
    public function sync(): array
    {
        $onDisk = [];
        foreach (self::ROOTS as $root) {
            $dir = $this->public . DIRECTORY_SEPARATOR . $root;
            if (!is_dir($dir)) continue;
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (!$file->isFile() || str_starts_with($file->getFilename(), '.')) continue;
                if (!in_array(strtolower($file->getExtension()), self::EXTENSIONS, true)) continue;
                $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($this->public) + 1));
                $onDisk[$rel] = $file;
            }
        }

        $known = Media::select('path', 'file_modified_at', 'storage')->get()->keyBy('path');
        $added = 0;
        $rows = [];
        foreach ($onDisk as $rel => $file) {
            $mtime = date('Y-m-d H:i:s', $file->getMTime());
            if (isset($known[$rel])) {
                $row = $known[$rel];
                // replaced on the server (new upload with the same name) → upload again; an unchanged
                // server copy of a file already in S3 (kept with --keep-local) stays "s3"
                if ((string) $row->file_modified_at !== $mtime) {
                    Media::where('path', $rel)->update($this->describe($rel, $file) + ['storage' => 'local', 'updated_at' => now()]);
                }
                continue;
            }
            $rows[] = ['path' => $rel, 'storage' => 'local'] + $this->describe($rel, $file) + ['created_at' => now(), 'updated_at' => now()];
            $added++;
            if (count($rows) >= 200) { Media::insert($rows); $rows = []; }
        }
        if ($rows) Media::insert($rows);

        // a file missing on the server is only "gone" if it was not moved to S3
        $gone = $known->filter(fn ($r) => $r->storage !== 's3' && !isset($onDisk[$r->path]))->keys()->all();
        foreach (array_chunk($gone, 500) as $chunk) Media::whereIn('path', $chunk)->delete();

        return [$added, count($gone)];
    }

    private function describe(string $rel, \SplFileInfo $file): array
    {
        $ext = strtolower($file->getExtension());
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp',
            'svg' => 'image/svg+xml', 'avif' => 'image/avif', 'pdf' => 'application/pdf', 'csv' => 'text/csv',
            'mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', default => null,
        };
        [$w, $h] = [null, null];
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            $size = @getimagesize($file->getPathname());
            if ($size) [$w, $h] = [$size[0], $size[1]];
        }
        $slash = strrpos($rel, '/');
        return [
            'folder' => $slash === false ? '' : substr($rel, 0, $slash),
            'filename' => $file->getFilename(),
            'mime' => $mime,
            'size' => $file->getSize(),
            'width' => $w,
            'height' => $h,
            'file_modified_at' => date('Y-m-d H:i:s', $file->getMTime()),
        ];
    }

    /**
     * Used / unused: search every text column of every table (soft-deleted rows ignored) for each
     * file's name. Generic on purpose, so new image fields are covered without code changes.
     * Returns [used, unused].
     */
    public function scanUsage(): array
    {
        $refs = []; // filename => ["table.column", ...]
        $db = DB::getDatabaseName();
        $columns = DB::select(
            "SELECT TABLE_NAME t, COLUMN_NAME c FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND DATA_TYPE IN ('char','varchar','tinytext','text','mediumtext','longtext','json')",
            [$db]
        );
        $byTable = [];
        foreach ($columns as $col) {
            if (in_array($col->t, self::SKIP_TABLES, true)) continue;
            $byTable[$col->t][] = $col->c;
        }
        $softDeletes = collect(DB::select(
            "SELECT TABLE_NAME t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND COLUMN_NAME = 'deleted_at'", [$db]
        ))->pluck('t')->flip();

        $pattern = '~([^/\\\\"\'<>,|=?#\r\n]+?\.(?:' . implode('|', self::EXTENSIONS) . '))(?![a-z0-9])~i';
        foreach ($byTable as $table => $cols) {
            $query = DB::table($table)->select($cols);
            if (isset($softDeletes[$table])) $query->whereNull('deleted_at');
            foreach ($query->cursor() as $row) {
                foreach ($cols as $c) {
                    $value = $row->$c;
                    if ($value === null || $value === '' || !preg_match('~\.(' . implode('|', self::EXTENSIONS) . ')~i', $value)) continue;
                    if (str_contains($value, '%')) $value .= ' ' . rawurldecode($value);
                    if (!preg_match_all($pattern, $value, $m)) continue;
                    foreach ($m[1] as $name) {
                        // case-insensitive: e.g. products say "ORAT74713.jpg", the file is "ORAT74713.JPG"
                        $name = mb_strtolower(trim($name));
                        $refs[$name]["$table.$c"] = true;
                        // 364 real file names contain spaces ("download (2).jpg"), so a match may start with
                        // other words ("Banner 1766_x.jpg"): also count every ending after a space. Errs
                        // towards "used", the safe side when deleting.
                        $offset = 0;
                        while (($pos = strpos($name, ' ', $offset)) !== false) {
                            $tail = ltrim(substr($name, $pos + 1));
                            if ($tail !== '') $refs[$tail]["$table.$c"] = true;
                            $offset = $pos + 1;
                        }
                    }
                }
            }
        }

        $used = 0;
        $now = now();
        DB::transaction(function () use ($refs, &$used, $now) {
            foreach (Media::select('id', 'filename', 'used', 'used_in')->cursor() as $media) {
                $where = array_keys($refs[mb_strtolower($media->filename)] ?? []);
                sort($where);
                $isUsed = !empty($where);
                if ($isUsed) $used++;
                if ($media->used !== $isUsed || ($media->used_in ?? []) !== $where) {
                    Media::where('id', $media->id)->update(['used' => $isUsed, 'used_in' => json_encode($where), 'usage_checked_at' => $now]);
                }
            }
            Media::query()->update(['usage_checked_at' => $now]);
        });
        return [$used, Media::count() - $used];
    }

    /** Save a file uploaded from the library page / picker into upload/media. */
    public function store(UploadedFile $file): Media
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';
        $name = time() . '_' . Str::lower(Str::random(6)) . '_' . Str::limit($base, 60, '') . '.' . $ext;
        $dir = $this->public . '/' . self::LIBRARY_FOLDER;
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $file->move($dir, $name);

        $rel = self::LIBRARY_FOLDER . '/' . $name;
        $info = new \SplFileInfo($dir . '/' . $name);
        return Media::create(['path' => $rel, 'used' => false, 'used_in' => []] + $this->describe($rel, $info));
    }

    /**
     * Permanently delete unused files: the file in its folder, its optimized WebP copy and its row.
     * Usage is re-checked across the whole database first, so a file that became used since the
     * last check is skipped. Returns ['deleted' => n, 'skipped_used' => n, 'freed' => bytes, 'files' => [...]].
     */
    public function deleteUnused(array $ids): array
    {
        $this->sync();
        $this->scanUsage();

        $result = ['deleted' => 0, 'skipped_used' => 0, 'freed' => 0, 'files' => []];
        foreach (Media::whereIn('id', array_map('intval', $ids))->get() as $media) {
            if ($media->used !== false) { $result['skipped_used']++; continue; }
            if ($media->storage === 's3') {
                try {
                    $this->s3()->delete(array_filter([$media->path, $media->webp ? 'optimized/' . $media->path . '.webp' : null]));
                } catch (\Throwable $e) {
                    continue; // S3 unreachable: keep the row so it stays visible
                }
                $result['freed'] += (int) $media->size;
            }
            $abs = $this->resolve($media->path);
            if ($abs) {
                $size = (int) @filesize($abs);
                if (!@unlink($abs)) continue; // locked / no permission: keep the row so it stays visible
                if ($media->storage !== 's3') $result['freed'] += $size;
            }
            foreach (['.webp', '.none'] as $suffix) {
                $copy = $this->public . '/optimized/' . $media->path . $suffix;
                if (is_file($copy)) @unlink($copy);
            }
            $media->delete();
            $result['deleted']++;
            $result['files'][] = $media->path;
        }
        return $result;
    }

    /**
     * Fill the `media` table from the bucket itself, for a server whose upload folders are empty
     * because the files were moved to S3 from another machine (staging / production copies of the
     * database). Every upload*\/ object becomes an "s3" row; its optimized WebP copy is noted. Rows
     * already in the table only get storage/webp/size refreshed (alt text and usage are kept).
     * Returns ['added', 'updated', 'webp'].
     */
    public function importFromS3(?callable $progress = null): array
    {
        $originals = [];
        $optimized = [];
        foreach ($this->s3()->getDriver()->listContents('', true) as $item) {
            if (!$item->isFile()) continue;
            $key = $item->path();
            // optimized/<path>.webp is the WebP copy; other files there (".none" markers) are not
            if (str_starts_with($key, 'optimized/')) {
                if (str_ends_with($key, '.webp') && $item->fileSize() > 0) $optimized[mb_strtolower(substr($key, 10, -5))] = true;
                continue;
            }
            $root = explode('/', $key, 2)[0];
            if (!in_array($root, self::ROOTS, true)) continue;
            if (!in_array(strtolower(pathinfo($key, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) continue;
            $originals[$key] = [$item->fileSize(), $item->lastModified()];
        }

        $known = Media::select('id', 'path')->get()->keyBy(fn ($m) => mb_strtolower($m->path));
        $result = ['added' => 0, 'updated' => 0, 'webp' => 0];
        $rows = [];
        foreach ($originals as $key => [$size, $modified]) {
            $webp = isset($optimized[mb_strtolower($key)]);
            $result['webp'] += $webp ? 1 : 0;
            $fields = ['storage' => 's3', 'webp' => $webp, 'size' => (int) $size, 'offloaded_at' => now(), 'updated_at' => now()];
            if ($row = $known[mb_strtolower($key)] ?? null) {
                Media::whereKey($row->id)->update($fields);
                $result['updated']++;
            } else {
                $ext = strtolower(pathinfo($key, PATHINFO_EXTENSION));
                $slash = strrpos($key, '/');
                $rows[] = $fields + [
                    'path' => $key,
                    'folder' => $slash === false ? '' : substr($key, 0, $slash),
                    'filename' => basename($key),
                    'mime' => match ($ext) {
                        'jpg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp',
                        'svg' => 'image/svg+xml', 'avif' => 'image/avif', 'pdf' => 'application/pdf', 'csv' => 'text/csv',
                        'mp4' => 'video/mp4', 'webm' => 'video/webm', 'mov' => 'video/quicktime', default => null,
                    },
                    'file_modified_at' => $modified ? date('Y-m-d H:i:s', $modified) : null,
                    'created_at' => now(),
                ];
                $result['added']++;
                if (count($rows) >= 200) { Media::insert($rows); $rows = []; }
            }
            if ($progress) $progress($key);
        }
        if ($rows) Media::insert($rows);
        \App\Support\MediaUrl::flush();
        return $result;
    }

    private function s3(): \Illuminate\Contracts\Filesystem\Filesystem
    {
        return \Illuminate\Support\Facades\Storage::disk('s3');
    }

    /**
     * Move files that are still on the server to S3 (MEDIA_DISK=s3): upload the original under the same
     * path ("uploads/x.jpg"), plus its optimized WebP copy ("optimized/uploads/x.jpg.webp"), check that
     * both arrived with the right size, then delete the server copies. Already-moved files are skipped,
     * so it can be stopped and run again. Returns ['moved', 'webp', 'failed', 'bytes', 'errors' => [...]].
     */
    public function offload(?int $limit = null, bool $deleteLocal = true, ?callable $progress = null, ?array $onlyPaths = null): array
    {
        $this->sync();
        $optimizer = new \App\Support\ImageOptimizer(dirname($this->public));
        $s3 = $this->s3();
        $result = ['moved' => 0, 'webp' => 0, 'failed' => 0, 'bytes' => 0, 'errors' => []];
        $query = Media::where('storage', 'local')->orderBy('id');
        if ($onlyPaths !== null) $query->whereIn('path', $onlyPaths);
        if ($limit) $query->limit($limit);

        foreach ($query->get() as $media) {
            $abs = $this->public . '/' . $media->path;
            if (!is_file($abs)) continue;
            try {
                $this->putFile($s3, $media->path, $abs, $media->mime);

                // optimized WebP for photos (the site shows these; S3 can't convert on the fly)
                $hasWebp = false;
                if (in_array(strtolower(pathinfo($media->path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $status = $optimizer->isDone($media->path) ? (is_file($optimizer->webpPath($media->path)) ? 'webp' : 'original') : $optimizer->optimize($media->path);
                    $webpAbs = $optimizer->webpPath($media->path);
                    if ($status === 'webp' && is_file($webpAbs)) {
                        $this->putFile($s3, 'optimized/' . $media->path . '.webp', $webpAbs, 'image/webp');
                        $hasWebp = true;
                    }
                }

                $media->update(['storage' => 's3', 'webp' => $hasWebp, 'offloaded_at' => now()]);
                $result['moved']++;
                $result['bytes'] += (int) $media->size;
                if ($hasWebp) $result['webp']++;

                if ($deleteLocal) {
                    @unlink($abs);
                    foreach ([$optimizer->webpPath($media->path), $optimizer->skipMarkerPath($media->path)] as $copy) {
                        if (is_file($copy)) @unlink($copy);
                    }
                }
            } catch (\Throwable $e) {
                $result['failed']++;
                $result['errors'][] = $media->path . ': ' . mb_substr($e->getMessage(), 0, 200);
            }
            if ($progress) $progress($media, $result);
        }
        \App\Support\MediaUrl::flush();
        return $result;
    }

    /**
     * Remove server copies of files that are already in S3 – only after confirming the S3 copy has the
     * same size. Used after a first upload done with --keep-local. Returns ['deleted', 'kept', 'bytes'].
     */
    public function pruneLocalCopies(?callable $progress = null, ?array $onlyPaths = null): array
    {
        $optimizer = new \App\Support\ImageOptimizer(dirname($this->public));
        $s3 = $this->s3();
        $result = ['deleted' => 0, 'kept' => 0, 'bytes' => 0];
        $query = Media::where('storage', 's3')->orderBy('id');
        if ($onlyPaths !== null) $query->whereIn('path', $onlyPaths);
        foreach ($query->cursor() as $media) {
            $abs = $this->public . '/' . $media->path;
            if (!is_file($abs)) continue;
            try {
                $ok = (int) $s3->size($media->path) === (int) filesize($abs);
            } catch (\Throwable $e) {
                $ok = false;
            }
            if (!$ok) { $result['kept']++; continue; }
            $size = (int) filesize($abs);
            if (@unlink($abs)) {
                $result['deleted']++;
                $result['bytes'] += $size;
                foreach ([$optimizer->webpPath($media->path), $optimizer->skipMarkerPath($media->path)] as $copy) {
                    if (is_file($copy)) @unlink($copy);
                }
            }
            if ($progress) $progress($media, $result);
        }
        return $result;
    }

    /** Upload one file to S3 and confirm it arrived complete (same size), else throw. */
    private function putFile($s3, string $key, string $abs, ?string $mime): void
    {
        $stream = fopen($abs, 'rb');
        try {
            $s3->put($key, $stream, array_filter([
                'ContentType' => $mime ?: (mime_content_type($abs) ?: null),
                'CacheControl' => config('media.cache_control'),
            ]));
        } finally {
            if (is_resource($stream)) fclose($stream);
        }
        $local = filesize($abs);
        $remote = $s3->size($key);
        if ((int) $remote !== (int) $local) {
            throw new \RuntimeException("size check failed for $key (server $local, S3 $remote)");
        }
    }

    /**
     * A temporary copy of a library file, for "Choose from library" on upload fields: from the server
     * when it is there, otherwise downloaded from S3. The caller deletes it. Null when unsafe / missing.
     */
    public function copyToTemp(string $rel): ?string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'media');
        if ($tmp === false) return null;
        if ($abs = $this->resolve($rel)) {
            return copy($abs, $tmp) ? $tmp : null;
        }
        $rel = ltrim(str_replace('\\', '/', $rel), '/');
        if (str_contains($rel, '..') || !in_array(strtok($rel, '/'), self::ROOTS, true)) { @unlink($tmp); return null; }
        $media = Media::where('path', $rel)->where('storage', 's3')->first();
        if (!$media) { @unlink($tmp); return null; }
        try {
            $in = $this->s3()->readStream($rel);
            $out = fopen($tmp, 'wb');
            stream_copy_to_stream($in, $out);
            fclose($out);
            if (is_resource($in)) fclose($in);
            return $tmp;
        } catch (\Throwable $e) {
            @unlink($tmp);
            return null;
        }
    }

    /** A library path that is safe to read: inside an upload root, no "..", file exists. */
    public function resolve(string $rel): ?string
    {
        $rel = ltrim(str_replace('\\', '/', $rel), '/');
        if ($rel === '' || str_contains($rel, '..')) return null;
        $root = strtok($rel, '/');
        if (!in_array($root, self::ROOTS, true)) return null;
        if (!in_array(strtolower(pathinfo($rel, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) return null;
        $abs = $this->public . '/' . $rel;
        return is_file($abs) ? $abs : null;
    }
}
