<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\ExhibitionProduct;
use App\Models\admin\ExhibitionProductVariant;
class ExhibitionOrderProduct extends Model
{
    use HasFactory;
    public function product()
    { 
        return $this->belongsTo(ExhibitionProduct::class, 'product_id');
    }
     public function variants()
    {
        return $this->belongsTo(ExhibitionProductVariant::class, 'varient_id');
    }
}
