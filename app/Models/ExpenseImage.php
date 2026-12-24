<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseImage extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $appends = ['url'];

    /** Public address of the photo / PDF (S3 once moved). Older rows hold cut-off base64 text: no address. */
    public function getUrlAttribute(): ?string
    {
        return is_string($this->file) && str_starts_with($this->file, 'upload/') ? media_url($this->file) : null;
    }
}
