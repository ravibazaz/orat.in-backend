<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopOnlineText extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
    ];
}


