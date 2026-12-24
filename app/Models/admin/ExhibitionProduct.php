<?php

namespace App\Models\admin;
use App\Models\admin\Category;
use App\Models\admin\Designer;
use App\Models\admin\ProductOccution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\ExhibitionProductVariant;
use App\Models\ExhibitionProductImage;

class ExhibitionProduct extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function variants()
    {
        return $this->hasMany(ExhibitionProductVariant::class,'product_id');
    }
    public function images()
    {
        return $this->hasMany(ExhibitionProductImage::class,'product_id');
    }
}
