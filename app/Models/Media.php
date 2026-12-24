<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A file in the media library (public/upload/* or public/uploads). */
class Media extends Model
{
    protected $table = 'media';
    protected $guarded = [];
    protected $casts = [
        'used' => 'boolean',
        'used_in' => 'array',
        'usage_checked_at' => 'datetime',
        'file_modified_at' => 'datetime',
    ];

    public function url(): string
    {
        // server or S3 (optimized WebP when available) – see config/media.php
        return media_url($this->path);
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    public function sizeLabel(): string
    {
        $b = (int) $this->size;
        if ($b >= 1048576) return round($b / 1048576, 1) . ' MB';
        if ($b >= 1024) return round($b / 1024) . ' KB';
        return $b . ' B';
    }

    /** "upload/banner" → "Banner", "uploads" → "Products". */
    public static function folderLabel(string $folder): string
    {
        if ($folder === 'uploads') return 'Products';
        if ($folder === 'upload') return 'Upload (root)';
        return ucwords(str_replace(['upload/', '_', '-'], ['', ' ', ' '], $folder));
    }
}
