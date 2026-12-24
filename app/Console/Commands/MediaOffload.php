<?php

namespace App\Console\Commands;

use App\Services\MediaLibrary;
use Illuminate\Console\Command;

/**
 * Move uploaded images / videos / PDFs from public/upload* to the S3 bucket (MEDIA_DISK=s3).
 * Safe to stop and run again: files already in S3 are skipped; a server copy is only deleted
 * after its S3 copy is confirmed (same size).
 */
class MediaOffload extends Command
{
    protected $signature = 'media:offload {--limit= : Move at most this many files} {--keep-local : Upload but keep the server copies}
                            {--prune-local : Only delete server copies of files already confirmed in S3}
                            {--import : Fill the media list from the bucket (server whose files were moved from another machine)}';
    protected $description = 'Move uploaded media from the server to the S3 bucket (AWS_BUCKET)';

    public function handle(MediaLibrary $library): int
    {
        if (config('media.disk') !== 's3' || config('media.url') === '') {
            $this->error('Set MEDIA_DISK=s3 and MEDIA_URL in .env first.');
            return self::FAILURE;
        }
        if ($this->option('import')) {
            $r = $library->importFromS3();
            $this->info(sprintf('Media list filled from the bucket: %d added, %d updated, %d with an optimized WebP copy.', $r['added'], $r['updated'], $r['webp']));
            return self::SUCCESS;
        }
        if ($this->option('prune-local')) {
            $r = $library->pruneLocalCopies();
            $this->info(sprintf('Deleted %d server copies (%.1f MB) whose S3 copy was confirmed. Kept %d (S3 copy missing or different).', $r['deleted'], $r['bytes'] / 1048576, $r['kept']));
            return $r['kept'] ? self::FAILURE : self::SUCCESS;
        }
        $total = \App\Models\Media::where('storage', 'local')->count();
        $this->info("Files on the server to move: $total (bucket " . config('filesystems.disks.s3.bucket') . ')');
        $bar = $this->output->createProgressBar((int) ($this->option('limit') ?: $total));
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:6s% %message%');
        $bar->setMessage('');
        $result = $library->offload(
            $this->option('limit') ? (int) $this->option('limit') : null,
            !$this->option('keep-local'),
            function ($media, $r) use ($bar) { $bar->setMessage(round($r['bytes'] / 1048576) . ' MB'); $bar->advance(); }
        );
        $bar->finish();
        $this->newLine(2);
        $this->info(sprintf('Moved %d file(s), %.1f MB (%d with an optimized WebP copy). Failed: %d.', $result['moved'], $result['bytes'] / 1048576, $result['webp'], $result['failed']));
        foreach (array_slice($result['errors'], 0, 20) as $err) $this->warn('  ' . $err);
        $this->line('Still on the server: ' . \App\Models\Media::where('storage', 'local')->count());
        return $result['failed'] ? self::FAILURE : self::SUCCESS;
    }
}
