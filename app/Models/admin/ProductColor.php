<?php

namespace App\Models\admin;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function variants() {
        return $this->hasMany(ProductVariant::class, 'product_color_id');
    }
}
