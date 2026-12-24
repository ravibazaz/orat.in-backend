<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class ProductStock extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function product_details() {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
