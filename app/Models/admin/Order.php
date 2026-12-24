<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\admin\OrderProduct;
use App\Models\admin\UserAddress;
class Order extends Model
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
    public function giftorder()
    {
        return $this->hasOne(GiftOrder::class, 'order_id');
    }
    public function userbilladdress()
    {
        return $this->belongsTo(UserAddress::class, 'user_bill_address_id');
    }
     public function orderproduct()
    {
        return $this->hasMany(OrderProduct::class,'order_id');
    }
}
