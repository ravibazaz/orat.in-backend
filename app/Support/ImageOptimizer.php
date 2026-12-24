<?php

namespace App\Support;

/**
 * Creates web-optimized copies of uploaded images: resized to what the site displays and
 * converted to WebP. Originals are never modified.
 *
 *   public/uploads/abc.jpg  ->  public/optimized/uploads/abc.jpg.webp
 *   (if WebP would not be smaller, an empty  ...jpg.none  marker is written and the original is served)
 *
 * Served automatically to browsers that accept WebP (root .htaccess / server-local.php);
 * other browsers keep getting the original. Plain PHP (GD) - no framework dependency, so the
 * local dev router can use it too.
 */
class ImageOptimizer
{
    /** Folders whose images are full-width banners (keep more width). */
    private const BANNER_DIRS = [
        'upload/banner', 'upload/subbanner', 'upload/product_page_banner', 'upload/best_seller_banner',
        'upload/product_details_banner', 'upload/campaign', 'upload/category', 'uploads/home_screen', 'upload/book_appointment',
    ];
    private const BANNER_MAX = [2000, 2000];   // width, height
    private const DEFAULT_MAX = [1200, 1800];  // product photos are 2:3 and shown at most ~600px wide (x2 for retina)
    private const QUALITY = 80;
    private const MAX_SOURCE_PIXELS = 60000000; // skip absurdly large images (GD memory)

    public function __construct(private string $root)
    {
        $this->root = rtrim(str_replace('\\', '/', $root), '/');
    }

    /** "uploads/abc.jpg" style path (relative to public/) or null if not an optimizable upload. */
    public static function normalize(string $relative): ?string
    {
        $relative = ltrim(str_replace('\\', '/', rawurldecode($relative)), '/');
        if (str_starts_with($relative, 'public/')) {
            $relative = substr($relative, 7);
        }
        if (!preg_match('#^uploads?/[^\0]+\.(jpe?g|png|webp)$#i', $relative) || str_contains($relative, '..')) {
            return null;
        }
        return $relative;
    }

    public function sourcePath(string $relative): string
    {
        return $this->root . '/public/' . $relative;
    }

    public function webpPath(string $relative): string
    {
        return $this->root . '/public/optimized/' . $relative . '.webp';
    }

    public function skipMarkerPath(string $relative): string
    {
        return $this->root . '/public/optimized/' . $relative . '.none';
    }

    /** True when an up-to-date optimized copy or "keep original" marker exists. */
    public function isDone(string $relative): bool
    {
        $src = $this->sourcePath($relative);
        foreach ([$this->webpPath($relative), $this->skipMarkerPath($relative)] as $out) {
            if (is_file($out) && filemtime($out) >= filemtime($src)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Optimize one image. Returns 'webp' (smaller copy written), 'original' (keep original)
     * or 'error'. Safe to call concurrently (atomic rename).
     */
    public function optimize(string $relative): string
    {
        $src = $this->sourcePath($relative);
        $realRoot = realpath($this->root . '/public');
        $realSrc = realpath($src);
        if (!$realSrc || !$realRoot || !str_starts_with(str_replace('\\', '/', $realSrc), str_replace('\\', '/', $realRoot) . '/') || !is_file($realSrc)) {
            return 'error';
        }
        if (!function_exists('imagewebp')) {
            return 'error';
        }

        $info = @getimagesize($realSrc);
        if (!$info || $info[0] * $info[1] > self::MAX_SOURCE_PIXELS) {
            return $this->markOriginal($relative);
        }
        if ((int) ini_get('memory_limit') > 0 && $this->bytes(ini_get('memory_limit')) < 1024 * 1024 * 1024) {
            @ini_set('memory_limit', '1024M');
        }

        $image = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($realSrc),
            IMAGETYPE_PNG => @imagecreatefrompng($realSrc),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($realSrc) : false, // full-size WebP uploads get resized too
            default => false,
        };
        if (!$image) {
            return $this->markOriginal($relative);
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $image = $this->applyExifOrientation($image, $realSrc);
        }

        [$maxW, $maxH] = $this->isBanner($relative) ? self::BANNER_MAX : self::DEFAULT_MAX;
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $maxW / $w, $maxH / $h);
        if ($scale < 1) {
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));
            $resized = imagecreatetruecolor($nw, $nh);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagefill($resized, 0, 0, imagecolorallocatealpha($resized, 0, 0, 0, 127));
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($image);
            $image = $resized;
        } else {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $out = $this->webpPath($relative);
        if (!is_dir(dirname($out))) {
            @mkdir(dirname($out), 0755, true);
        }
        $tmp = $out . '.' . getmypid() . '.' . mt_rand() . '.tmp';
        $ok = @imagewebp($image, $tmp, self::QUALITY);
        imagedestroy($image);
        if (!$ok || !is_file($tmp) || filesize($tmp) === 0) {
            @unlink($tmp);
            return 'error';
        }

        // Only worth it if smaller than the original
        if (filesize($tmp) >= filesize($realSrc)) {
            @unlink($tmp);
            return $this->markOriginal($relative);
        }
        @unlink($this->skipMarkerPath($relative));
        if (!@rename($tmp, $out)) {
            @unlink($out);
            if (!@rename($tmp, $out)) {
                @unlink($tmp);
                return 'error';
            }
        }
        return 'webp';
    }

    private function markOriginal(string $relative): string
    {
        $marker = $this->skipMarkerPath($relative);
        if (!is_dir(dirname($marker))) {
            @mkdir(dirname($marker), 0755, true);
        }
        @unlink($this->webpPath($relative));
        @touch($marker);
        return 'original';
    }

    private function isBanner(string $relative): bool
    {
        foreach (self::BANNER_DIRS as $dir) {
            if (str_starts_with($relative, $dir . '/')) {
                return true;
            }
        }
        return false;
    }

    /** Cameras store rotation in EXIF; browsers apply it, GD does not - so rotate the pixels. */
    private function applyExifOrientation($image, string $path)
    {
        $orientation = $this->readOrientation($path);
        return match ($orientation) {
            2 => $this->flip($image, IMG_FLIP_HORIZONTAL),
            3 => imagerotate($image, 180, 0),
            4 => $this->flip($image, IMG_FLIP_VERTICAL),
            5 => $this->flip(imagerotate($image, -90, 0), IMG_FLIP_HORIZONTAL),
            6 => imagerotate($image, -90, 0),
            7 => $this->flip(imagerotate($image, 90, 0), IMG_FLIP_HORIZONTAL),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }

    private function flip($image, int $mode)
    {
        imageflip($image, $mode);
        return $image;
    }

    /** EXIF orientation (1-8). Uses ext/exif when available, otherwise a minimal JPEG APP1 reader. */
    public function readOrientation(string $path): int
    {
        if (function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            return (int) ($exif['Orientation'] ?? 1);
        }
        return $this->readOrientationFromJpeg($path);
    }

    /** Minimal EXIF reader for servers without ext/exif: returns the Orientation tag of a JPEG (1 if none). */
    public function readOrientationFromJpeg(string $path): int
    {
        $fh = @fopen($path, 'rb');
        if (!$fh) {
            return 1;
        }
        try {
            if (fread($fh, 2) !== "\xFF\xD8") {
                return 1;
            }
            while (!feof($fh)) {
                $marker = fread($fh, 2);
                if (strlen($marker) < 2 || $marker[0] !== "\xFF") {
                    return 1;
                }
                $len = unpack('n', fread($fh, 2))[1] ?? 0;
                if ($marker === "\xFF\xE1") { // APP1
                    $data = fread($fh, $len - 2);
                    if (substr($data, 0, 6) !== "Exif\0\0") {
                        return 1;
                    }
                    $tiff = substr($data, 6);
                    $le = substr($tiff, 0, 2) === 'II';
                    $u16 = fn ($b, $o) => unpack($le ? 'v' : 'n', substr($b, $o, 2))[1];
                    $u32 = fn ($b, $o) => unpack($le ? 'V' : 'N', substr($b, $o, 4))[1];
                    $ifd = $u32($tiff, 4);
                    $count = $u16($tiff, $ifd);
                    for ($i = 0; $i < $count; $i++) {
                        $entry = $ifd + 2 + $i * 12;
                        if ($u16($tiff, $entry) === 0x0112) {
                            return (int) $u16($tiff, $entry + 8);
                        }
                    }
                    return 1;
                }
                if ($marker === "\xFF\xDA") { // start of scan: no EXIF
                    return 1;
                }
                fseek($fh, $len - 2, SEEK_CUR);
            }
        } finally {
            fclose($fh);
        }
        return 1;
    }

    private function bytes(string $value): int
    {
        $value = trim($value);
        $n = (int) $value;
        return match (strtolower(substr($value, -1))) {
            'g' => $n * 1024 ** 3,
            'm' => $n * 1024 ** 2,
            'k' => $n * 1024,
            default => $n,
        };
    }
}
