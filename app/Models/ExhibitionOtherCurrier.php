<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\Exhibition;
use App\Models\ExhibitionOtherCurrierCharge;
class ExhibitionOtherCurrier extends Model
{
    use HasFactory;
    protected $guarded = [];
    
    public function exhibition_name()
    {
        return $this->belongsTo(Exhibition::class, 'exhibition_id');
    }
    public function couriercharge()
    {
        return $this->hasMany(ExhibitionOtherCurrierCharge::class,'courier_id');
    }
}
