<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PaymobService implements PaymentGatewayInterface
{
    // Test and live share this address; the integration id decides the mode.
    private const API = 'https://accept.paymob.com/api';

    // Paymob signs these values, joined in this order.
    private const HMAC_KEYS = [
        'amount_cents', 'created_at', 'currency', 'error_occured', 'has_parent_transaction',
        'id', 'integration_id', 'is_3d_secure', 'is_auth', 'is_capture', 'is_refunded',
        'is_standalone_payment', 'is_voided', 'order.id', 'owner', 'pending',
        'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success',
    ];

    private string $apiKey;

    private string $integrationId;

    private string $iframeId;

    private string $hmacSecret;

    private bool $isLive;

    public function __construct()
    {
        $this->apiKey = (string) config('services.paymob.api_key');
        $this->integrationId = (string) config('services.paymob.integration_id');
        $this->iframeId = (string) config('services.paymob.iframe_id');
        $this->hmacSecret = (string) config('services.paymob.hmac_secret');
        $this->isLive = (bool) config('services.paymob.live');
    }

    public function unavailableReason(bool $forAdmin = false): ?string
    {
        if (in_array('', [$this->apiKey, $this->integrationId, $this->iframeId, $this->hmacSecret], true)) {
            return 'no_keys';
        }

        // Test cards would "pay" for real orders: only an admin may use test mode.
        if (! $this->isLive && ! $forAdmin) {
            return 'test_mode';
        }

        return $this->answers() ? null : 'no_answer';
    }

    /** Whether Paymob accepts our key right now. Remembered, so pages don't wait for it each time. */
    private function answers(): bool
    {
        $key = 'paymob:answers:'.md5($this->apiKey);
        $answers = Cache::get($key);

        if ($answers === null) {
            $answers = isset($this->apiRequest('POST', '/auth/tokens', ['api_key' => $this->apiKey], timeout: 5)['token']);
            Cache::put($key, $answers, $answers ? 600 : 60);
        }

        return $answers;
    }

    public function initiatePayment(array $orderData): array
    {
        try {
            // Step 1: Get authentication token
            $authResponse = $this->apiRequest('POST', '/auth/tokens', [
                'api_key' => $this->apiKey,
            ]);

            if (! isset($authResponse['token'])) {
                return ['success' => false, 'message' => 'فشل الاتصال ببوابة الدفع'];
            }

            $token = $authResponse['token'];

            // Step 2: Create order
            $orderResponse = $this->apiRequest('POST', '/ecommerce/orders', [
                'auth_token' => $token,
                'delivery_needed' => false,
                'amount_cents' => (int) round($orderData['total'] * 100),
                'currency' => 'EGP',
                'merchant_order_id' => $orderData['order_number'] ?? null,
                'items' => [],
            ]);

            if (! isset($orderResponse['id'])) {
                return ['success' => false, 'message' => 'فشل إنشاء الطلب في بوابة الدفع'];
            }

            $paymobOrderId = $orderResponse['id'];

            // Step 3: Generate payment key
            $billingData = [
                'first_name' => $orderData['first_name'],
                'last_name' => $orderData['last_name'],
                'email' => ($orderData['email'] ?? '') ?: 'NA',
                'phone_number' => $orderData['phone'],
                'apartment' => $orderData['apartment_number'] ?? 'NA',
                'floor' => $orderData['floor_number'] ?? 'NA',
                'street' => $orderData['street_address'],
                'building' => $orderData['building_number'] ?? 'NA',
                'city' => $orderData['city'],
                'country' => 'EG',
                'state' => $orderData['governorate'],
                'postal_code' => 'NA',
                'most_specific' => $orderData['area'] ?? $orderData['city'],
            ];

            $paymentKeyResponse = $this->apiRequest('POST', '/acceptance/payment_keys', [
                'auth_token' => $token,
                'amount_cents' => (int) round($orderData['total'] * 100),
                'expiration' => 3600,
                'order_id' => $paymobOrderId,
                'billing_data' => $billingData,
                'currency' => 'EGP',
                'integration_id' => (int) $this->integrationId,
                'lock_order_when_paid' => false,
            ]);

            if (! isset($paymentKeyResponse['token'])) {
                return ['success' => false, 'message' => 'فشل إنشاء مفتاح الدفع'];
            }

            $paymentToken = $paymentKeyResponse['token'];

            // Return iframe URL
            $iframeUrl = self::API."/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}";

            return [
                'success' => true,
                'payment_url' => $iframeUrl,
                'transaction_id' => $paymobOrderId,
                'payment_token' => $paymentToken,
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'حدث خطأ في بوابة الدفع: '.$e->getMessage()];
        }
    }

    /**
     * Checks a callback from Paymob: the signature first, then the transaction itself, asked
     * for from our side. Only that answer says which order was paid and how much; the
     * callback's own order number is not covered by the signature.
     */
    public function verifyPayment(array $paymentData): array
    {
        $transaction = $paymentData['obj'] ?? $paymentData;

        if (! $this->hasValidHmac($transaction, (string) ($paymentData['hmac'] ?? ''))) {
            return ['success' => false, 'valid' => false, 'message' => 'توقيع غير صالح'];
        }

        $token = $this->apiRequest('POST', '/auth/tokens', ['api_key' => $this->apiKey])['token'] ?? null;
        $transaction = $token
            ? $this->apiRequest('GET', '/acceptance/transactions/'.(int) ($transaction['id'] ?? 0), [], $token)
            : [];

        if (! isset($transaction['id'], $transaction['success'])) {
            return ['success' => false, 'valid' => false, 'message' => 'فشل التحقق من الدفع'];
        }

        $is = fn (string $flag) => filter_var($transaction[$flag] ?? false, FILTER_VALIDATE_BOOL);
        $paid = $is('success') && ! $is('pending') && ! $is('is_voided') && ! $is('is_refunded')
            && (! $is('is_auth') || $is('is_captured'))
            && ($transaction['currency'] ?? 'EGP') === 'EGP';

        return [
            'success' => $paid,
            'valid' => true,
            'status' => $paid ? 'paid' : ($is('pending') ? 'pending' : 'failed'),
            'transaction_id' => $transaction['id'],
            'order_number' => data_get($transaction, 'order.merchant_order_id'),
            'amount' => ($transaction['amount_cents'] ?? 0) / 100,
        ];
    }

    public function refundPayment(string $transactionId, float $amount): array
    {
        try {
            $authResponse = $this->apiRequest('POST', '/auth/tokens', [
                'api_key' => $this->apiKey,
            ]);

            if (! isset($authResponse['token'])) {
                return ['success' => false, 'message' => 'فشل الاتصال ببوابة الدفع'];
            }

            $token = $authResponse['token'];

            $refundResponse = $this->apiRequest('POST',
                '/acceptance/void_refund/refund',
                [
                    'auth_token' => $token,
                    'transaction_id' => (int) $transactionId,
                    'amount_cents' => (int) round($amount * 100),
                ]
            );

            return [
                'success' => ($refundResponse['success'] ?? false),
                'message' => $refundResponse['success'] ? 'تم استرداد المبلغ بنجاح' : 'فشل استرداد المبلغ',
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'خطأ في استرداد المبلغ'];
        }
    }

    private function apiRequest(string $method, string $path, array $data = [], ?string $token = null, int $timeout = 30): array
    {
        try {
            $request = Http::timeout($timeout)->connectTimeout(5)->acceptJson();
            $request = $token ? $request->withToken($token) : $request;
            $response = $method === 'GET' ? $request->get(self::API.$path) : $request->post(self::API.$path, $data);

            return $response->successful() ? (array) $response->json() : [];
        } catch (\Throwable $e) {
            report($e);

            return [];
        }
    }

    private function hasValidHmac(array $transaction, string $hmac): bool
    {
        if ($this->hmacSecret === '' || $hmac === '') {
            return false;
        }

        $signed = '';
        foreach (self::HMAC_KEYS as $key) {
            // The browser callback is flat ("order", and PHP reads "source_data.pan" as source_data_pan).
            $value = data_get($transaction, $key)
                ?? $transaction[str_replace('.', '_', $key)]
                ?? ($key === 'order.id' ? ($transaction['order'] ?? '') : '');
            $signed .= is_bool($value) ? ($value ? 'true' : 'false') : (is_scalar($value) ? $value : '');
        }

        return hash_equals(hash_hmac('sha512', $signed, $this->hmacSecret), $hmac);
    }
}
