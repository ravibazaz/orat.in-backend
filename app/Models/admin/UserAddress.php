<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\Country;
use App\Models\admin\State;
use App\Models\admin\City;
class UserAddress extends Model
{
    use HasFactory;

    public function country_name()
    {
        return $this->belongsTo(Country::class, 'country');
    }
    public function state_name()
    {
        return $this->belongsTo(State::class, 'state');
    }
    public function city_name()
    {
        return $this->belongsTo(City::class, 'city');
    }
}
