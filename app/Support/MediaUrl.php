<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Builds public addresses for uploaded files (see config/media.php and media_url()). */
class MediaUrl
{
    /** @var array<string,array{0:string,1:bool}>|null path => [storage, has WebP on S3] (loaded once per request) */
    private static ?array $index = null;

    public static function onS3(): bool
    {
        return config('media.disk') === 's3' && config('media.url') !== '';
    }

    /** "public/uploads/x.jpg", "/public/upload/a/b.jpg", "uploads/x.jpg" → "uploads/x.jpg" */
    public static function relative(string $path): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($path, 'public/')) $path = substr($path, 7);
        return $path;
    }

    public static function to(string $path = ''): string
    {
        $rel = self::relative($path);
        if (!self::onS3()) {
            return url('/public/' . $rel);
        }
        // Only point at S3 once the file is there: during the move (and for the moments between an
        // admin upload and its offload) files still on the server are served from the server.
        [$storage, $webp, $actual] = self::lookup($rel);
        if ($storage === 'local' || ($storage === null && $rel !== '' && is_file(public_path($rel)))) {
            return url('/public/' . $rel);
        }
        // S3 names are case-sensitive: the database may say "ORAT74713.jpg" for the file "ORAT74713.JPG"
        $rel = $actual ?? $rel;
        $key = $webp ? 'optimized/' . $rel . '.webp' : $rel;
        return config('media.url') . '/' . self::encode($key);
    }

    /** Address of the original file in the bucket (no WebP swap) – downloads, PDFs, admin "open original". */
    public static function original(string $path = ''): string
    {
        $rel = self::relative($path);
        if (!self::onS3()) return url('/public/' . $rel);
        return config('media.url') . '/' . self::encode(self::lookup($rel)[2] ?? $rel);
    }

    public static function encode(string $key): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $key)));
    }

    /**
     * [storage ('local'|'s3'|null when not in the library), has optimized WebP on S3, actual path].
     * Matched without regard to upper/lower case, like Windows and MySQL do, but S3 does not.
     */
    private static function lookup(string $rel): array
    {
        if ($rel === '' || str_ends_with($rel, '/')) return [null, false, null];
        if (self::$index === null) {
            self::$index = [];
            try {
                foreach (DB::table('media')->select('path', 'storage', 'webp')->cursor() as $r) {
                    self::$index[mb_strtolower($r->path)] = [$r->storage, (bool) $r->webp, $r->path];
                }
            } catch (\Throwable $e) {
                // table missing (fresh install): fall back to "on the server if the file is there"
            }
        }
        return self::$index[mb_strtolower($rel)] ?? [null, false, null];
    }

    /** After uploads change (offload), forget the cached list. */
    public static function flush(): void
    {
        self::$index = null;
    }
}
