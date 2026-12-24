<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductDetailsBanner extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'timer_enabled' => 'boolean',
            'timer_duration' => 'integer',
            'timer_ends_at' => 'datetime',
            'status' => 'string',
        ];
    }
}
