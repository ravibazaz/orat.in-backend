<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CelebrityCloset extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'celebrity_closets';

    protected $guarded = [];
}
