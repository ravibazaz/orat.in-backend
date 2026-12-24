<?php

namespace Tests\Feature\Security;

use App\Models\admin\UserAddress;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Passport\Passport;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Security fix #4: customer endpoints need a login token and only touch the token owner's data. */
class CustomerApiAuthTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    public function test_guests_get_401_on_customer_endpoints()
    {
        foreach (['order_history', 'order_details', 'cancel_order', 'address_list', 'add_address', 'get_address', 'delete_address',
                  'profile_update', 'get_allcarts', 'add_cart', 'get_total_discount', 'create_payment_order', 'place_order'] as $endpoint) {
            $this->postJson("/api/web/$endpoint", ['user_id' => 1, 'order_id' => 1])->assertStatus(401);
        }
    }

    public function test_user_id_in_request_is_ignored()
    {
        [$me, $victim] = [$this->makeUser(), $this->makeUser()];
        $this->makeOrder($victim);
        Passport::actingAs($me, [], 'api');

        $response = $this->postJson('/api/web/order_history', ['user_id' => $victim->id])->assertOk()->json();
        $this->assertSame(0, (int) $response['total'], "another customer's orders were returned");
    }

    public function test_cannot_access_another_customers_order()
    {
        [$me, $victim] = [$this->makeUser(), $this->makeUser()];
        $order = $this->makeOrder($victim);
        Passport::actingAs($me, [], 'api');

        $this->postJson('/api/web/order_details', ['order_id' => $order->id, 'user_id' => $victim->id])->assertStatus(404);
        $this->postJson('/api/web/cancel_order', ['order_id' => $order->id])->assertJson(['success' => false]);
        $this->postJson('/api/web/exchange_order', ['order_id' => $order->id])->assertStatus(404);
    }

    public function test_owner_can_access_own_order()
    {
        $me = $this->makeUser();
        $order = $this->makeOrder($me);
        Passport::actingAs($me, [], 'api');
        $this->postJson('/api/web/order_details', ['order_id' => $order->id])->assertOk()->assertJson(['success' => true]);
    }

    public function test_cannot_read_edit_or_delete_another_customers_address()
    {
        [$me, $victim] = [$this->makeUser(), $this->makeUser()];
        $address = $this->makeAddress($victim);
        Passport::actingAs($me, [], 'api');

        $this->assertNull($this->postJson('/api/web/get_address', ['id' => $address->id])->json('data'));
        $this->postJson('/api/web/delete_address', ['id' => $address->id]);
        $this->assertTrue(UserAddress::whereKey($address->id)->exists());
        $this->postJson('/api/web/add_address', ['address_id' => $address->id, 'mobileno' => '8888888888', 'zipcode' => '700002',
            'firstname' => 'X', 'lastname' => 'Y', 'streetaddress' => 'Z', 'country' => 1, 'states' => 1, 'city' => 1])->assertStatus(404);
        $this->assertSame('9999999999', UserAddress::find($address->id)->phone);
    }

    public function test_optional_endpoints_drop_user_id_for_guests()
    {
        $request = \Illuminate\Http\Request::create('/x', 'POST', ['user_id' => 12345]);
        (new \App\Http\Middleware\BindAuthenticatedUser)->handle($request, fn () => response(''), 'optional');
        $this->assertNull($request->input('user_id'));
    }

    public function test_real_bearer_token_works_end_to_end()
    {
        $me = $this->makeUser();
        $token = $me->createToken('test')->accessToken;
        $this->withHeader('Authorization', "Bearer $token")->postJson('/api/web/address_list', ['user_id' => 1])->assertOk();
    }

    public function test_auth_endpoints_are_rate_limited()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/web/login', ['email' => 'nobody@example.test', 'password' => 'x']);
        }
        $this->postJson('/api/web/login', ['email' => 'nobody@example.test', 'password' => 'x'])->assertStatus(429);
    }
}
