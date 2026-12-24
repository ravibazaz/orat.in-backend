<?php

namespace Tests\Feature;

use App\Http\Controllers\web_api\ProductApiController;
use App\Models\User;
use App\Services\CheckoutPaymentService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Passport\Passport;
use Mockery;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Checkout as guest: a separate, short-lived guest identity per checkout. */
class GuestCheckoutTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    protected function startGuest(string $email = 'guest.buyer@example.test'): array
    {
        return $this->postJson('/api/web/guest_checkout', ['name' => 'Asha Guest', 'email' => $email, 'phone' => '9876543210'])
            ->assertOk()->json('data');
    }

    public function test_guest_details_are_validated()
    {
        $this->postJson('/api/web/guest_checkout', ['name' => 'A', 'email' => 'not-an-email', 'phone' => '12'])
            ->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_guest_checkout_creates_a_separate_guest_identity()
    {
        $data = $this->startGuest('Guest.Buyer@Example.test');

        $this->assertNotEmpty($data['token']);
        $this->assertSame('guest.buyer@example.test', $data['user']['email'], 'shop shows the email the guest typed');
        $this->assertTrue($data['user']['is_guest']);

        $guest = User::find($data['user']['id']);
        $this->assertSame('guest', $guest->user_type);
        $this->assertTrue($guest->is_guest);
        $this->assertStringEndsWith('@guest.invalid', $guest->email, 'login email is a placeholder');
        $this->assertSame('guest.buyer@example.test', $guest->contact_email);
        $this->assertSame('9876543210', $guest->phone_no);
        $this->assertNull($guest->password);
    }

    public function test_guest_never_gets_access_to_an_existing_account()
    {
        $customer = $this->makeUser();
        $this->makeOrder($customer);
        $this->makeAddress($customer);

        $data = $this->startGuest($customer->email);
        $this->assertNotSame($customer->id, $data['user']['id']);

        $this->app['auth']->forgetGuards();
        $headers = ['Authorization' => 'Bearer ' . $data['token']];
        $this->postJson('/api/web/order_history', ['user_id' => $customer->id], $headers)->assertOk()->assertJson(['total' => 0]);
        $this->assertCount(0, $this->postJson('/api/web/address_list', ['user_id' => $customer->id], $headers)->json('data') ?? []);
        $this->assertSame($customer->email, User::find($customer->id)->email, 'existing account unchanged');
    }

    public function test_two_guests_with_the_same_email_do_not_see_each_other()
    {
        $first = $this->startGuest('same@example.test');
        $this->makeOrder(User::find($first['user']['id']));

        $second = $this->startGuest('same@example.test');
        $this->assertNotSame($first['user']['id'], $second['user']['id']);

        $this->app['auth']->forgetGuards();
        $this->postJson('/api/web/order_history', [], ['Authorization' => 'Bearer ' . $second['token']])->assertJson(['total' => 0]);
    }

    public function test_guest_token_works_for_address_and_payment_steps()
    {
        $data = $this->startGuest();
        $this->app['auth']->forgetGuards();
        $headers = ['Authorization' => 'Bearer ' . $data['token']];

        $this->postJson('/api/web/add_address', ['mobileno' => '9876543210', 'zipcode' => '700001', 'firstname' => 'Asha', 'lastname' => 'Guest',
            'streetaddress' => '1 Park Street', 'country' => 1, 'states' => 1, 'city' => 1], $headers)->assertOk()->assertJson(['status' => true]);
        $this->assertCount(1, $this->postJson('/api/web/address_list', [], $headers)->json('data'));

        // empty cart -> no payment order, but the guest is authenticated (422, not 401)
        $this->postJson('/api/web/create_payment_order', [], $headers)->assertStatus(422);
    }

    public function test_guest_cannot_use_the_admin_panel()
    {
        $guest = User::find($this->startGuest()['user']['id']);
        $this->actingAs($guest)->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_guest_session_ends_when_the_order_is_placed()
    {
        $guest = User::find($this->startGuest()['user']['id']);
        $address = $this->makeAddress($guest);
        $token = $guest->createToken('guestCheckout');

        // Payment verified (mocked) and order creation stubbed: no Razorpay, courier or email calls.
        $payments = Mockery::mock(CheckoutPaymentService::class);
        $payments->shouldReceive('verify')->andReturn('pay_guest_test');
        $this->app->instance(CheckoutPaymentService::class, $payments);
        $controller = Mockery::mock(ProductApiController::class)->makePartial()->shouldAllowMockingProtectedMethods();
        $controller->shouldReceive('placeOrderAfterPayment')->andReturn(response()->json(['success' => true, 'data' => ['id' => 1]]));
        $this->app->instance(ProductApiController::class, $controller);

        $headers = ['Authorization' => 'Bearer ' . $token->accessToken];
        $this->postJson('/api/web/place_order', ['razorpay_payment_id' => 'pay_guest_test', 'razorpay_order_id' => 'order_x',
            'razorpay_signature' => 'sig', 'user_address_id' => $address->id], $headers)->assertOk();

        $this->assertTrue((bool) $token->token->fresh()->revoked, 'guest token revoked after the order');
        $this->app['auth']->forgetGuards();
        $this->postJson('/api/web/address_list', [], $headers)->assertStatus(401);
    }

    public function test_registered_customer_session_is_not_ended_by_an_order()
    {
        $customer = $this->makeUser();
        $address = $this->makeAddress($customer);
        $token = $customer->createToken('test');

        $payments = Mockery::mock(CheckoutPaymentService::class);
        $payments->shouldReceive('verify')->andReturn('pay_customer_test');
        $this->app->instance(CheckoutPaymentService::class, $payments);
        $controller = Mockery::mock(ProductApiController::class)->makePartial()->shouldAllowMockingProtectedMethods();
        $controller->shouldReceive('placeOrderAfterPayment')->andReturn(response()->json(['success' => true]));
        $this->app->instance(ProductApiController::class, $controller);

        $this->postJson('/api/web/place_order', ['razorpay_payment_id' => 'pay_customer_test', 'razorpay_order_id' => 'order_y',
            'razorpay_signature' => 'sig', 'user_address_id' => $address->id], ['Authorization' => 'Bearer ' . $token->accessToken])->assertOk();

        $this->assertFalse((bool) $token->token->fresh()->revoked);
    }

    public function test_guest_checkout_is_rate_limited()
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/web/guest_checkout', ['name' => 'x', 'email' => 'bad', 'phone' => '1']);
        }
        $this->postJson('/api/web/guest_checkout', ['name' => 'x', 'email' => 'bad', 'phone' => '1'])->assertStatus(429);
    }
}
