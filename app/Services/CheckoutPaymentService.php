<?php

namespace App\Services;

use App\Http\Controllers\web_api\UserController;
use App\Models\admin\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Server-side checkout payment: works out what the customer owes from the
 * cart in the database, creates the matching Razorpay order, and verifies a
 * completed payment before an order may be placed.
 */
class CheckoutPaymentService
{
    public function __construct(protected RazorpayService $razorpay)
    {
    }

    /**
     * Amount payable (rupees) for the user's cart, or null if the cart is empty.
     *
     * Uses the same API responses the payment page uses (get_allcarts +
     * get_total_discount) and the same formula as payment.jsx
     * executeGetTotalDiscount(), so the customer is charged exactly the
     * amount shown at checkout: a coupon does not apply to items that are
     * already discounted.
     */
    public function payableAmount(int $userId): ?float
    {
        $users = app(UserController::class);
        $totals = $users->get_total_discount(Request::create('/', 'POST', ['user_id' => $userId]))->getData(true);
        if (empty($totals['success'])) {
            return null;
        }

        if (empty($totals['couponapplied'])) {
            return max(0, (float) $totals['total_amount']);
        }

        $carts = $users->get_allcarts(Request::create('/', 'POST', ['user_id' => $userId]))->getData(true);
        $items = !empty($carts['success']) ? ($carts['data'] ?? []) : [];

        // Mirrors payment.jsx: every cart row counts as one unit.
        $original = fn ($i) => (float) ($i['price'] ?? 0);
        $payable = fn ($i) => (float) (($i['saleprice'] ?? 0) ?: ($i['price'] ?? 0));
        $isRealDiscounted = function ($i) {
            $amount = (float) ($i['discount_amount'] ?? 0);
            $price = (float) ($i['price'] ?? 0);
            $sale = (float) ($i['saleprice'] ?? 0);
            return $amount > 0 && $price > 0 && $sale > 0 && $price > $sale;
        };

        $allOriginal = array_sum(array_map($original, $items));
        $allPayable = array_sum(array_map($payable, $items));
        $itemLevelDiscount = max(0, $allOriginal - $allPayable);
        $eligiblePayable = array_sum(array_map($payable, array_filter($items, fn ($i) => !$isRealDiscounted($i))));

        $apiCouponDiscount = max(0, (float) ($totals['total_discount'] ?? 0) - $itemLevelDiscount);
        $couponDiscount = $allPayable > 0 ? round($apiCouponDiscount * ($eligiblePayable / $allPayable)) : 0;

        $final = $allOriginal - ($itemLevelDiscount + $couponDiscount)
            - (float) ($totals['price_slab_discount'] ?? 0)
            + (float) ($totals['total_tax_amount'] ?? 0);

        return max(0, $final);
    }

    public static function toPaise(float $rupees): int
    {
        return (int) round($rupees * 100);
    }

    /** Create the Razorpay order the checkout must pay. */
    public function createOrder(int $userId): array
    {
        $amount = $this->payableAmount($userId);
        if ($amount === null || $amount <= 0) {
            throw new CheckoutPaymentException('Your cart is empty or has no payable amount.', 422);
        }

        $paise = self::toPaise($amount);
        $order = $this->razorpay->createOrder($paise, 'orat_u' . $userId . '_' . time(), [
            'user_id' => (string) $userId,
        ]);

        // Dashboard → Payments: every attempt is counted (paid / failed / abandoned)
        try {
            \App\Models\PaymentAttempt::create([
                'razorpay_order_id' => $order['id'],
                'user_id' => $userId,
                'amount' => $paise / 100,
                'status' => 'created',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Payment attempt not recorded: ' . $e->getMessage()); // never block checkout
        }

        return [
            'order_id' => $order['id'],
            'amount' => $order['amount'],
            'currency' => $order['currency'],
            'key' => $this->razorpay->keyId(),
        ];
    }

    /**
     * Verify a checkout payment for this user. Returns the verified payment ID
     * or throws CheckoutPaymentException.
     */
    public function verify(int $userId, ?string $orderId, ?string $paymentId, ?string $signature): string
    {
        // Dashboard → Payments: record the outcome of this attempt (belongs-to-user checked inside)
        try {
            $verified = $this->verifyPayment($userId, $orderId, $paymentId, $signature);
        } catch (CheckoutPaymentException $e) {
            $this->recordAttempt($userId, $orderId, 'failed', ['payment_id' => $paymentId ?: null, 'failure_reason' => mb_substr($e->getMessage(), 0, 500)]);
            throw $e;
        }
        $this->recordAttempt($userId, $orderId, 'paid', ['payment_id' => $verified, 'failure_reason' => null]);
        return $verified;
    }

    private function recordAttempt(int $userId, ?string $orderId, string $status, array $extra): void
    {
        try {
            $attempt = \App\Models\PaymentAttempt::where('razorpay_order_id', (string) $orderId)->first();
            if ($attempt && (int) $attempt->user_id === $userId) {
                \App\Models\PaymentAttempt::mark($attempt->razorpay_order_id, $status, $extra);
            }
        } catch (\Throwable $e) {
            Log::warning('Payment attempt status not recorded: ' . $e->getMessage());
        }
    }

    private function verifyPayment(int $userId, ?string $orderId, ?string $paymentId, ?string $signature): string
    {
        $orderId = (string) $orderId;
        $paymentId = (string) $paymentId;

        if (!$this->razorpay->isValidSignature($orderId, $paymentId, (string) $signature)) {
            throw new CheckoutPaymentException('Payment could not be verified.', 422);
        }

        if (Order::where('payment_id', $paymentId)->exists()) {
            throw new CheckoutPaymentException('This payment has already been used for an order.', 409);
        }

        try {
            $rzOrder = $this->razorpay->fetchOrder($orderId);
            $payment = $this->razorpay->fetchPayment($paymentId);
        } catch (RuntimeException $e) {
            throw new CheckoutPaymentException('Payment could not be verified with Razorpay. Please contact support.', 502);
        }

        if ((string) ($rzOrder['notes']['user_id'] ?? '') !== (string) $userId) {
            throw new CheckoutPaymentException('This payment does not belong to your account.', 403);
        }
        if (($payment['order_id'] ?? null) !== $orderId
            || ($payment['currency'] ?? null) !== 'INR'
            || (int) ($payment['amount'] ?? 0) !== (int) $rzOrder['amount']) {
            throw new CheckoutPaymentException('Payment details do not match the order.', 422);
        }

        // The cart must still cost what was paid (e.g. not changed in another tab).
        $expected = $this->payableAmount($userId);
        if ($expected === null || self::toPaise($expected) !== (int) $rzOrder['amount']) {
            Log::warning('Checkout amount mismatch', [
                'user_id' => $userId,
                'payment_id' => $paymentId,
                'paid_paise' => $rzOrder['amount'],
                'expected_paise' => $expected === null ? null : self::toPaise($expected),
            ]);
            throw new CheckoutPaymentException('Your cart changed after payment. Please contact support with payment ID ' . $paymentId . '.', 409);
        }

        $status = $payment['status'] ?? '';
        if ($status === 'authorized') {
            try {
                $payment = $this->razorpay->capturePayment($paymentId, (int) $rzOrder['amount']);
                $status = $payment['status'] ?? '';
            } catch (RuntimeException $e) {
                throw new CheckoutPaymentException('Payment could not be captured. Please contact support.', 502);
            }
        }
        if ($status !== 'captured') {
            throw new CheckoutPaymentException('Payment has not been completed.', 422);
        }

        return $paymentId;
    }
}
