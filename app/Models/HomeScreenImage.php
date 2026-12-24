<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeScreenImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_url',
        'image_path',
        'status'
    ];

    /**
     * image_url is saved as a full address ("https://admin.orat.in/public/uploads/home_screen/x.jpg").
     * Read it through media_url() so it points to S3 once the file has moved (MEDIA_DISK=s3).
     */
    public function getImageUrlAttribute($value)
    {
        if (is_string($value) && preg_match('#/public/(uploads?/.+)$#', rawurldecode(parse_url($value, PHP_URL_PATH) ?: ''), $m)) {
            return media_url($m[1]);
        }
        return $value;
    }
}
