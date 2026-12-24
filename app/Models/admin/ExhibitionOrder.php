<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\admin\ExhibitionOrderProduct;
use App\Models\admin\UserAddress;
class ExhibitionOrder extends Model
{
    use HasFactory;
     public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function useraddress()
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id');
    }
    public function userbilladdress()
    {
        return $this->belongsTo(UserAddress::class, 'user_bill_address_id');
    }
     public function orderproduct()
    {
        return $this->hasMany(ExhibitionOrderProduct::class,'order_id');
    }
}
