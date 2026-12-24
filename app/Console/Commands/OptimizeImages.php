<?php

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Bulk-create optimized WebP copies of all uploaded images (public/upload, public/uploads).
 * Safe to stop and re-run: finished images are skipped. New uploads are also optimized
 * automatically the first time they are viewed, so running this is optional but makes
 * the first visits fast.
 *
 *   php artisan images:optimize            # everything not done yet
 *   php artisan images:optimize --limit=200
 *   php artisan images:optimize --force    # redo all
 */
class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--limit=0 : Stop after this many images} {--force : Re-optimize images that are already done}';

    protected $description = 'Create resized WebP copies of uploaded images in public/optimized';

    public function handle(): int
    {
        @ini_set('memory_limit', '1024M');
        $optimizer = new ImageOptimizer(base_path());
        $limit = (int) $this->option('limit');
        $stats = ['webp' => 0, 'original' => 0, 'error' => 0, 'skipped' => 0];
        $savedBytes = 0;
        $processed = 0;

        foreach (['upload', 'uploads'] as $dir) {
            $base = public_path($dir);
            if (!is_dir($base)) {
                continue;
            }
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                $relative = ImageOptimizer::normalize($dir . '/' . str_replace('\\', '/', substr($file->getPathname(), strlen($base) + 1)));
                if ($relative === null) {
                    continue;
                }
                if (!$this->option('force') && $optimizer->isDone($relative)) {
                    $stats['skipped']++;
                    continue;
                }
                $result = $optimizer->optimize($relative);
                $stats[$result]++;
                if ($result === 'webp') {
                    $savedBytes += filesize($optimizer->sourcePath($relative)) - filesize($optimizer->webpPath($relative));
                }
                if (++$processed % 50 === 0) {
                    $this->line(sprintf('%d processed (%d webp, %d kept original, %d errors) - saved %.1f MB so far',
                        $processed, $stats['webp'], $stats['original'], $stats['error'], $savedBytes / 1048576));
                }
                if ($limit && $processed >= $limit) {
                    break 2;
                }
            }
        }

        $this->info(sprintf('Done: %d webp created, %d kept original, %d errors, %d already done. Saved %.1f MB.',
            $stats['webp'], $stats['original'], $stats['error'], $stats['skipped'], $savedBytes / 1048576));
        return self::SUCCESS;
    }
}
