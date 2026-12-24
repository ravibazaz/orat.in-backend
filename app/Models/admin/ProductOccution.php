<?php

namespace App\Models\admin;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;

class ProductOccution extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function products() {
        return $this->hasMany(Product::class, 'occution_id');
    }
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
