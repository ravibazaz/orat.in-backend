<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Minimal Razorpay REST client: create orders and verify payments server-side.
 * https://razorpay.com/docs/api/
 */
class RazorpayService
{
    protected const BASE_URL = 'https://api.razorpay.com/v1';

    protected string $keyId;
    protected string $keySecret;

    public function __construct()
    {
        $this->keyId = (string) config('services.razorpay.key_id');
        $this->keySecret = (string) config('services.razorpay.key_secret');

        if ($this->keyId === '' || $this->keySecret === '') {
            throw new RuntimeException('Razorpay is not configured (RAZORPAY_KEY_ID / RAZORPAY_KEY_SECRET missing in .env).');
        }
    }

    public function keyId(): string
    {
        return $this->keyId;
    }

    /** Create a Razorpay order. $amountPaise is an integer number of paise. */
    public function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        return $this->request('post', '/orders', [
            'amount' => $amountPaise,
            'currency' => 'INR',
            'receipt' => substr($receipt, 0, 40),
            'notes' => $notes,
        ]);
    }

    public function fetchOrder(string $orderId): array
    {
        return $this->request('get', '/orders/' . rawurlencode($orderId));
    }

    public function fetchPayment(string $paymentId): array
    {
        return $this->request('get', '/payments/' . rawurlencode($paymentId));
    }

    public function capturePayment(string $paymentId, int $amountPaise): array
    {
        return $this->request('post', '/payments/' . rawurlencode($paymentId) . '/capture', [
            'amount' => $amountPaise,
            'currency' => 'INR',
        ]);
    }

    /** Checkout signature: HMAC-SHA256 of "order_id|payment_id" with the key secret. */
    public function isValidSignature(string $orderId, string $paymentId, string $signature): bool
    {
        if ($orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret);
        return hash_equals($expected, $signature);
    }

    protected function request(string $method, string $path, array $data = []): array
    {
        $response = Http::withBasicAuth($this->keyId, $this->keySecret)
            ->acceptJson()
            ->timeout(20)
            ->{$method}(self::BASE_URL . $path, $data);

        if (!$response->successful()) {
            Log::error('Razorpay API error', [
                'path' => $path,
                'status' => $response->status(),
                'error' => $response->json('error'),
            ]);
            throw new RuntimeException('Razorpay request failed: ' . ($response->json('error.description') ?? $response->status()));
        }

        return $response->json() ?? [];
    }
}
