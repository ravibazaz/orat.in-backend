<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\ExhibitionProduct;

class ExhibitionInventory extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function product_name()
    {
        return $this->belongsTo(ExhibitionProduct::class, 'product_id');
    }
}
