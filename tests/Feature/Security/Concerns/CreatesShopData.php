<?php

namespace Tests\Feature\Security\Concerns;

use App\Models\User;
use App\Models\admin\Order;
use App\Models\admin\UserAddress;
use Illuminate\Support\Str;

/** Helpers that create throw-away records (tests use DatabaseTransactions, so nothing is kept). */
trait CreatesShopData
{
    protected function makeUser(string $type = 'customer'): User
    {
        $user = new User;
        $user->name = 'Test ' . ucfirst($type);
        $user->email = 'test-' . Str::random(12) . '@example.test';
        $user->password = bcrypt('Secret-Pass-123');
        $user->user_type = $type;
        $user->status = 1;
        $user->save();
        return $user;
    }

    protected function makeOrder(User $user): Order
    {
        $order = new Order;
        $order->order_number = '#TEST' . Str::random(8);
        $order->user_id = $user->id;
        $order->total_amount = 1000;
        $order->status = 'Placed';
        $order->type = 'product_order';
        $order->payment_id = 'pay_test_' . Str::random(10);
        $order->save();
        return $order;
    }

    protected function makeAddress(User $user): UserAddress
    {
        $address = new UserAddress;
        $address->user_id = $user->id;
        $address->first_name = 'Test';
        $address->last_name = 'User';
        $address->phone = '9999999999';
        $address->address = '1 Test Street';
        $address->zip_code = '700001';
        $address->save();
        return $address;
    }
}
