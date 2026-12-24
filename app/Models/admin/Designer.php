<?php

namespace App\Models\admin;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designer extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function products() {
        return $this->hasMany(Product::class, 'designer_id');
    }
}
