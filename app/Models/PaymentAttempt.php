<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One Razorpay checkout attempt: created → paid / failed / abandoned (dashboard "Payments"). */
class PaymentAttempt extends Model
{
    protected $guarded = [];

    /**
     * Move to a new status. "paid" always wins (a retry after a failure can still succeed);
     * "failed" only from created/abandoned; "abandoned" only from created.
     */
    public static function mark(?string $razorpayOrderId, string $status, array $extra = []): void
    {
        if (!$razorpayOrderId) return;
        $attempt = static::where('razorpay_order_id', $razorpayOrderId)->first();
        if (!$attempt) return;
        $allowed = [
            'paid' => ['created', 'failed', 'abandoned', 'paid'],
            'failed' => ['created', 'abandoned'],
            'abandoned' => ['created'],
        ][$status] ?? [];
        if (!in_array($attempt->status, $allowed, true)) return;
        $attempt->update(['status' => $status] + $extra);
    }
}
