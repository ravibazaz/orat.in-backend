<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExhibitionHotel extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function exhibition_hotel_payment()
    {
        return $this->hasMany(ExhibitionHotelPayment::class);
    }
}
