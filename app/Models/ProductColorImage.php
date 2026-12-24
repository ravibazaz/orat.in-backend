<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\ProductVariant;
class ProductColorImage extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function varient()
    {
        return $this->belongsTo(ProductVariant::class,'varient_id');
    }
}
