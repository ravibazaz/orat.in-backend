<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\admin\GiftCard;
class CartProduct extends Model
{
    use HasFactory;
    public function product()
    { 
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function gift()
    { 
        return $this->belongsTo(GiftCard::class, 'gift_id');
    }
}
