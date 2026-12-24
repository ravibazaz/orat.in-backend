<?php

namespace Tests\Feature\Security;

use App\Models\admin\Order;
use App\Services\CheckoutPaymentException;
use App\Services\CheckoutPaymentService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\Passport;
use Mockery;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Security fix #3: an order is only created for a verified, unused, correctly paid Razorpay payment. */
class CheckoutPaymentTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    protected const AMOUNT_PAISE = 123400; // ₹1,234

    /** Service with the cart amount fixed, so tests don't depend on catalogue data. */
    protected function service(?float $payable = 1234.0): CheckoutPaymentService
    {
        $service = Mockery::mock(CheckoutPaymentService::class, [app(\App\Services\RazorpayService::class)])->makePartial();
        $service->shouldReceive('payableAmount')->andReturn($payable);
        return $service;
    }

    protected function sign(string $orderId, string $paymentId): string
    {
        return hash_hmac('sha256', "$orderId|$paymentId", config('services.razorpay.key_secret'));
    }

    protected function fakeRazorpay(array $order = [], array $payment = []): void
    {
        Http::swap(new Factory);
        Http::fake([
            'api.razorpay.com/v1/orders/*' => Http::response($order + ['id' => 'order_1', 'amount' => self::AMOUNT_PAISE, 'currency' => 'INR', 'notes' => ['user_id' => '0']]),
            'api.razorpay.com/v1/payments/*/capture' => Http::response(['id' => 'pay_1', 'status' => 'captured', 'amount' => self::AMOUNT_PAISE]),
            'api.razorpay.com/v1/payments/*' => Http::response($payment + ['id' => 'pay_1', 'order_id' => 'order_1', 'currency' => 'INR', 'amount' => self::AMOUNT_PAISE, 'status' => 'captured']),
        ]);
    }

    protected function assertRejected(callable $verify, int $status, string $case): void
    {
        try {
            $verify();
            $this->fail("payment accepted: $case");
        } catch (CheckoutPaymentException $e) {
            $this->assertSame($status, $e->status(), "$case: " . $e->getMessage());
        }
    }

    public function test_valid_payment_is_accepted_and_authorized_payment_is_captured()
    {
        $user = $this->makeUser();
        $sig = $this->sign('order_1', 'pay_1');

        $this->fakeRazorpay(['notes' => ['user_id' => (string) $user->id]]);
        $this->assertSame('pay_1', $this->service()->verify($user->id, 'order_1', 'pay_1', $sig));

        $this->fakeRazorpay(['notes' => ['user_id' => (string) $user->id]], ['status' => 'authorized']);
        $this->assertSame('pay_1', $this->service()->verify($user->id, 'order_1', 'pay_1', $sig));
    }

    public function test_tampered_payments_are_rejected()
    {
        $user = $this->makeUser();
        $mine = ['notes' => ['user_id' => (string) $user->id]];
        $sig = $this->sign('order_1', 'pay_1');

        $cases = [
            'bad signature' => [$mine, [], 'forged', 1234.0, 422],
            'order of another customer' => [['notes' => ['user_id' => '999999']], [], $sig, 1234.0, 403],
            'paid ₹1 for the cart' => [$mine + ['amount' => 100], ['amount' => 100], $sig, 1234.0, 409],
            'payment amount differs from order' => [$mine, ['amount' => 100], $sig, 1234.0, 422],
            'payment belongs to other order' => [$mine, ['order_id' => 'order_other'], $sig, 1234.0, 422],
            'failed payment' => [$mine, ['status' => 'failed'], $sig, 1234.0, 422],
            'cart emptied after paying' => [$mine, [], $sig, null, 409],
        ];
        foreach ($cases as $case => [$order, $payment, $signature, $payable, $status]) {
            $this->fakeRazorpay($order, $payment);
            $service = $this->service($payable);
            $this->assertRejected(fn () => $service->verify($user->id, 'order_1', 'pay_1', $signature), $status, $case);
        }
    }

    public function test_payment_cannot_be_reused()
    {
        $user = $this->makeUser();
        $existing = $this->makeOrder($user);
        $this->assertRejected(
            fn () => $this->service()->verify($user->id, 'order_1', $existing->payment_id, $this->sign('order_1', $existing->payment_id)),
            409,
            'reused payment'
        );
    }

    public function test_place_order_rejects_unverified_payment_and_foreign_address()
    {
        [$me, $other] = [$this->makeUser(), $this->makeUser()];
        $myAddress = $this->makeAddress($me);
        $otherAddress = $this->makeAddress($other);
        Passport::actingAs($me, [], 'api');
        $before = Order::count();

        $this->postJson('/api/web/place_order', ['payment_id' => 'anything', 'user_address_id' => $myAddress->id])->assertStatus(422);
        $this->postJson('/api/web/place_order', ['razorpay_payment_id' => 'pay_x', 'razorpay_order_id' => 'order_x',
            'razorpay_signature' => 'forged', 'user_address_id' => $myAddress->id])->assertStatus(422);
        $this->postJson('/api/web/place_order', ['user_address_id' => $otherAddress->id])->assertStatus(422)
            ->assertJsonFragment(['message' => 'Please select a valid shipping address.']);

        $this->assertSame($before, Order::count());
    }

    public function test_payment_order_needs_a_non_empty_cart()
    {
        Passport::actingAs($this->makeUser(), [], 'api');
        $this->postJson('/api/web/create_payment_order')->assertStatus(422);
    }
}
