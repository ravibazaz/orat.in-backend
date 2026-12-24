<?php

namespace Tests\Feature;

use App\Models\PaymentAttempt;
use App\Models\User;
use App\Services\CheckoutPaymentService;
use App\Services\DashboardStats;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Laravel\Passport\Passport;
use Mockery;
use Tests\Feature\Security\Concerns\CreatesShopData;
use Tests\TestCase;

/** Admin dashboard: sales by period, order status groups, payment attempts (paid / failed / abandoned). */
class DashboardTest extends TestCase
{
    use DatabaseTransactions, CreatesShopData;

    private function admin(): User
    {
        return User::where('user_type', 'Admin')->first() ?? $this->markTestSkipped('No admin user in database.');
    }

    private function service(): CheckoutPaymentService
    {
        $service = Mockery::mock(CheckoutPaymentService::class, [app(\App\Services\RazorpayService::class)])->makePartial();
        $service->shouldReceive('payableAmount')->andReturn(1234.0);
        return $service;
    }

    private function fakeRazorpay(int $userId, string $status = 'captured'): void
    {
        Http::swap(new Factory);
        Http::fake([
            'api.razorpay.com/v1/orders' => Http::response(['id' => 'order_dash1', 'amount' => 123400, 'currency' => 'INR']),
            'api.razorpay.com/v1/orders/*' => Http::response(['id' => 'order_dash1', 'amount' => 123400, 'currency' => 'INR', 'notes' => ['user_id' => (string) $userId]]),
            'api.razorpay.com/v1/payments/*' => Http::response(['id' => 'pay_dash1', 'order_id' => 'order_dash1', 'currency' => 'INR', 'amount' => 123400, 'status' => $status]),
        ]);
    }

    public function test_figures_match_the_orders_table()
    {
        [$start, $end] = DashboardStats::period('all');
        $s = (new DashboardStats())->summary($start, $end);

        $notCancelled = DB::table('orders')->whereRaw("LOWER(TRIM(COALESCE(status,''))) NOT IN ('cancelled','canceled','returned','refunded','failed')");
        $this->assertEqualsWithDelta((float) (clone $notCancelled)->sum('total_amount'), $s['net_sales'], 0.01, 'net sales');
        $this->assertSame((clone $notCancelled)->count(), $s['orders']);
        $this->assertSame(DB::table('orders')->count(), $s['orders_all'], 'success + in process + cancelled = all orders');
        $this->assertSame(DB::table('orders')->whereRaw("LOWER(status) = 'delivered'")->count(), $s['status']['success']['count']);
        $this->assertSame(DB::table('orders')->whereRaw("LOWER(status) = 'cancelled'")->count(), $s['status']['cancelled']['count']);
    }

    public function test_today_month_year_use_india_time()
    {
        [$start, , $startLocal] = DashboardStats::period('today');
        $this->assertSame('00:00', $startLocal->format('H:i'));
        $this->assertSame('18:30', $start->format('H:i'), 'midnight IST = 18:30 UTC the day before');
        [, , $m] = DashboardStats::period('month');
        $this->assertSame(1, (int) $m->format('d'));
        [, , $y] = DashboardStats::period('year');
        $this->assertSame('01-01', $y->format('m-d'));
        [, , $from, $to, $label] = DashboardStats::period('custom', '2026-12-01', '2026-12-05');
        $this->assertSame('2026-12-01', $from->toDateString());
        $this->assertSame('2026-12-06', $to->toDateString(), 'end date is included');
    }

    public function test_payment_attempts_are_tracked_paid_failed_abandoned()
    {
        $user = $this->makeUser();
        $this->fakeRazorpay($user->id);
        $this->service()->createOrder($user->id);
        $this->assertSame('created', PaymentAttempt::where('razorpay_order_id', 'order_dash1')->value('status'));
        $this->assertEquals(1234, PaymentAttempt::where('razorpay_order_id', 'order_dash1')->value('amount'));

        // wrong signature → failed, with the reason
        try { $this->service()->verify($user->id, 'order_dash1', 'pay_dash1', 'bad'); } catch (\Throwable $e) {}
        $a = PaymentAttempt::where('razorpay_order_id', 'order_dash1')->first();
        $this->assertSame('failed', $a->status);
        $this->assertStringContainsString('could not be verified', $a->failure_reason);

        // retry succeeds → paid
        $sig = hash_hmac('sha256', 'order_dash1|pay_dash1', config('services.razorpay.key_secret'));
        $this->service()->verify($user->id, 'order_dash1', 'pay_dash1', $sig);
        $this->assertSame('paid', $a->fresh()->status);
        $this->assertSame('pay_dash1', $a->fresh()->payment_id);

        // the shop can't turn a paid attempt into abandoned
        Passport::actingAs($user);
        $this->postJson('/api/web/payment_attempt_status', ['razorpay_order_id' => 'order_dash1', 'status' => 'abandoned'])->assertOk();
        $this->assertSame('paid', $a->fresh()->status);
    }

    public function test_shop_reports_only_change_the_customers_own_attempt()
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        PaymentAttempt::create(['razorpay_order_id' => 'order_mine', 'user_id' => $owner->id, 'amount' => 500, 'status' => 'created']);

        Passport::actingAs($other);
        $this->postJson('/api/web/payment_attempt_status', ['razorpay_order_id' => 'order_mine', 'status' => 'failed'])->assertOk();
        $this->assertSame('created', PaymentAttempt::where('razorpay_order_id', 'order_mine')->value('status'), 'other customer ignored');

        Passport::actingAs($owner);
        $this->postJson('/api/web/payment_attempt_status', ['razorpay_order_id' => 'order_mine', 'status' => 'failed', 'reason' => 'Card declined'])->assertOk();
        $this->assertSame('failed', PaymentAttempt::where('razorpay_order_id', 'order_mine')->value('status'));
        $this->postJson('/api/web/payment_attempt_status', ['razorpay_order_id' => 'order_mine', 'status' => 'abandoned'])->assertOk();
        $this->assertSame('failed', PaymentAttempt::where('razorpay_order_id', 'order_mine')->value('status'), 'closing the window after a failure stays failed');
        $this->postJson('/api/web/payment_attempt_status', ['razorpay_order_id' => 'order_mine', 'status' => 'paid'])->assertStatus(422);
    }

    public function test_dashboard_page_shows_the_figures()
    {
        PaymentAttempt::create(['razorpay_order_id' => 'order_d1', 'user_id' => 1, 'amount' => 900, 'status' => 'paid']);
        PaymentAttempt::create(['razorpay_order_id' => 'order_d2', 'user_id' => 1, 'amount' => 700, 'status' => 'failed']);
        [$start, $end] = DashboardStats::period('all');
        $net = (new DashboardStats())->summary($start, $end)['net_sales'];

        foreach (['today', 'month', 'year', 'all', 'last7'] as $range) {
            $this->actingAs($this->admin())->get('/admin/dashboard?range=' . $range)->assertOk()
                ->assertSee('Sales today')->assertSee('Orders by status')->assertSee('Payments');
        }
        $n = (string) round($net);
        $indian = strlen($n) > 3 ? preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($n, 0, -3)) . ',' . substr($n, -3) : $n;
        $this->actingAs($this->admin())->get('/admin/dashboard?range=all')
            ->assertSee('₹' . $indian)
            ->assertSee('Success rate 50%');
        $this->actingAs($this->admin())->get('/admin/dashboard?range=custom&from=2026-12-01&to=2026-12-23')->assertOk()->assertSee('01 Dec 2026');
    }
}
