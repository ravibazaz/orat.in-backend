<?php

namespace App\Http\Middleware;

use App\Services\MediaLibrary;
use Closure;
use Illuminate\Http\Request;

/**
 * MEDIA_DISK=s3: after any request that may have written files into public/upload* (admin forms,
 * shop invoices, exhibition app uploads, …), move the new files to S3 and remove the server copies.
 * Runs after the response is sent, so saving a form doesn't get slower. Existing controllers keep
 * saving to the server as before – no per-form changes needed.
 * Backstop: `php artisan media:offload` (also scheduled every 5 minutes).
 */
class OffloadMediaToS3
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    public function terminate(Request $request, $response): void
    {
        if (config('media.disk') !== 's3' || !in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return;
        }
        try {
            $result = app(MediaLibrary::class)->offload(50);
            if ($result['failed']) {
                \Log::warning('Media offload: some files could not be moved to S3', $result['errors']);
            }
        } catch (\Throwable $e) {
            \Log::warning('Media offload failed: ' . $e->getMessage()); // files stay on the server; retried next time
        }
    }
}
