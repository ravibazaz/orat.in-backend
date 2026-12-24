<?php

namespace App\Models\admin;
use App\Models\admin\Category;
use App\Models\admin\Designer;
use App\Models\admin\ProductOccution;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;

class ExhibitionProductVariant extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function size()
    {
        return $this->belongsTo(ProductSize::class, 'product_size_id');
    }

    public function color()
    {
        return $this->belongsTo(ProductColor::class, 'product_color_id');
    }
    
}
