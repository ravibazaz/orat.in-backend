<?php

namespace App\Http\Controllers;

use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Fallback for uploaded images that have no optimized copy yet (e.g. a new upload).
 * The root .htaccess only sends a request here when the browser accepts WebP and
 * public/optimized/... does not exist yet; afterwards Apache serves the WebP directly.
 */
class OptimizedImageController extends Controller
{
    public function show(Request $request, string $dir, string $path)
    {
        $relative = ImageOptimizer::normalize($dir . '/' . $path);
        if ($relative === null) { // not jpg/png/webp: same safety checks for the other media types
            $candidate = \App\Support\MediaUrl::relative(rawurldecode($dir . '/' . $path));
            $relative = preg_match('#^uploads?/[^\0]+\.(gif|avif|svg|pdf|mp4|webm|mov)$#i', $candidate) && !str_contains($candidate, '..') ? $candidate : null;
        }
        $optimizer = new ImageOptimizer(base_path());
        abort_if($relative === null, 404);

        // Moved to S3 (MEDIA_DISK=s3): old links – saved in the database, in sent emails, indexed by
        // Google, or built by the shop – keep working by redirecting to the bucket.
        if (!is_file($optimizer->sourcePath($relative))) {
            abort_unless(\App\Support\MediaUrl::onS3(), 404);
            $isImage = preg_match('/\.(jpe?g|png|webp)$/i', $relative);
            return redirect()->away($isImage ? media_url($relative) : \App\Support\MediaUrl::original($relative), 302)
                ->header('Cache-Control', 'public, max-age=86400');
        }
        if (!preg_match('/\.(jpe?g|png|webp)$/i', $relative)) {
            return response()->file($optimizer->sourcePath($relative)); // other types: serve as stored
        }

        $acceptsWebp = str_contains((string) $request->header('Accept'), 'image/webp');
        if ($acceptsWebp && !$optimizer->isDone($relative)) {
            $optimizer->optimize($relative);
        }

        $webp = $optimizer->webpPath($relative);
        $file = $acceptsWebp && is_file($webp) ? $webp : $optimizer->sourcePath($relative);

        return response()->file($file, [
            'Cache-Control' => 'public, max-age=2592000',
            'Vary' => 'Accept',
        ] + ($file === $webp ? ['Content-Type' => 'image/webp'] : []));
    }
}
