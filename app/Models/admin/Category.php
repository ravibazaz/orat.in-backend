<?php

namespace App\Models\admin;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Campaign;
class Category extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = [];
    public function products()
    {
        // Note: products.category_id can store comma-separated IDs.
        // Prefer Product::whereRaw('FIND_IN_SET(?, category_id)', [$this->id]) for accurate counts.
        return $this->hasMany(Product::class, 'category_id');
    }
     public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}