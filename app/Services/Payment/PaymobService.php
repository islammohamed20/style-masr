<?php

namespace App\Services\Payment;

use App\Models\Order;

class PaymobService implements PaymentGatewayInterface
{
    private string $apiKey;
    private string $integrationId;
    private string $iframeId;
    private string $hmacSecret;
    private bool $isLive;

    public function __construct()
    {
        $this->apiKey = config("services.paymob.api_key", "");
        $this->integrationId = config("services.paymob.integration_id", "");
        $this->iframeId = config("services.paymob.iframe_id", "");
        $this->hmacSecret = config("services.paymob.hmac_secret", "");
        $this->isLive = config("services.paymob.live", false);
    }

    public function initiatePayment(array $orderData): array
    {
        try {
            // Step 1: Get authentication token
            $authResponse = $this->apiRequest("POST", "https://accept.paymob.com/api/auth/tokens", [
                "api_key" => $this->apiKey,
            ]);

            if (!isset($authResponse["token"])) {
                return ["success" => false, "message" => "فشل الاتصال ببوابة الدفع"];
            }

            $token = $authResponse["token"];

            // Step 2: Create order
            $orderResponse = $this->apiRequest("POST", "https://accept.paymob.com/api/ecommerce/orders", [
                "auth_token" => $token,
                "delivery_needed" => false,
                "amount_cents" => (int) round($orderData["total"] * 100),
                "currency" => "EGP",
                "merchant_order_id" => $orderData["order_number"] ?? null,
                "items" => $orderData["items"] ?? [],
            ]);

            if (!isset($orderResponse["id"])) {
                return ["success" => false, "message" => "فشل إنشاء الطلب في بوابة الدفع"];
            }

            $paymobOrderId = $orderResponse["id"];

            // Step 3: Generate payment key
            $billingData = [
                "first_name" => $orderData["first_name"],
                "last_name" => $orderData["last_name"],
                "email" => $orderData["email"] ?? "customer@stylemasr.com",
                "phone_number" => $orderData["phone"],
                "apartment" => $orderData["apartment_number"] ?? "NA",
                "floor" => $orderData["floor_number"] ?? "NA",
                "street" => $orderData["street_address"],
                "building" => $orderData["building_number"] ?? "NA",
                "city" => $orderData["city"],
                "country" => "EG",
                "state" => $orderData["governorate"],
                "postal_code" => "NA",
                "most_specific" => $orderData["area"] ?? $orderData["city"],
            ];

            $paymentKeyResponse = $this->apiRequest("POST", "https://accept.paymob.com/api/acceptance/payment_keys", [
                "auth_token" => $token,
                "amount_cents" => (int) round($orderData["total"] * 100),
                "expiration" => 3600,
                "order_id" => $paymobOrderId,
                "billing_data" => $billingData,
                "currency" => "EGP",
                "integration_id" => (int) $this->integrationId,
                "lock_order_when_paid" => false,
            ]);

            if (!isset($paymentKeyResponse["token"])) {
                return ["success" => false, "message" => "فشل إنشاء مفتاح الدفع"];
            }

            $paymentToken = $paymentKeyResponse["token"];

            // Return iframe URL
            $iframeUrl = $this->isLive
                ? "https://accept.paymob.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}"
                : "https://accept.paymobsandbox.com/api/acceptance/iframes/{$this->iframeId}?payment_token={$paymentToken}";

            return [
                "success" => true,
                "payment_url" => $iframeUrl,
                "transaction_id" => $paymobOrderId,
                "payment_token" => $paymentToken,
            ];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "حدث خطأ في بوابة الدفع: " . $e->getMessage()];
        }
    }

    public function verifyPayment(array $paymentData): array
    {
        try {
            $hmac = $paymentData["hmac"] ?? "";
            $calculatedHmac = $this->calculateHmac($paymentData);

            if ($hmac !== $calculatedHmac) {
                return ["success" => false, "message" => "توقيع غير صالح"];
            }

            $transactionId = $paymentData["id"] ?? null;

            $authResponse = $this->apiRequest("POST", "https://accept.paymob.com/api/auth/tokens", [
                "api_key" => $this->apiKey,
            ]);

            if (!isset($authResponse["token"])) {
                return ["success" => false, "message" => "فشل التحقق من الدفع"];
            }

            $token = $authResponse["token"];

            $transactionResponse = $this->apiRequest("GET",
                "https://accept.paymob.com/api/acceptance/transactions/{$transactionId}",
                [],
                ["Authorization: Bearer {$token}"]
            );

            if (($transactionResponse["success"] ?? false) && ($transactionResponse["is_captured"] ?? false)) {
                return [
                    "success" => true,
                    "transaction_id" => $transactionResponse["id"],
                    "amount" => $transactionResponse["amount_cents"] / 100,
                    "order_number" => $paymentData["merchant_order_id"]
                        ?? data_get($paymentData, "obj.order.merchant_order_id")
                        ?? data_get($transactionResponse, "order.merchant_order_id"),
                    "status" => "paid",
                ];
            }

            return ["success" => false, "message" => "الدفع لم يكتمل"];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "خطأ في التحقق من الدفع"];
        }
    }

    public function refundPayment(string $transactionId, float $amount): array
    {
        try {
            $authResponse = $this->apiRequest("POST", "https://accept.paymob.com/api/auth/tokens", [
                "api_key" => $this->apiKey,
            ]);

            if (!isset($authResponse["token"])) {
                return ["success" => false, "message" => "فشل الاتصال ببوابة الدفع"];
            }

            $token = $authResponse["token"];

            $refundResponse = $this->apiRequest("POST",
                "https://accept.paymob.com/api/acceptance/void_refund/refund",
                [
                    "auth_token" => $token,
                    "transaction_id" => (int) $transactionId,
                    "amount_cents" => (int) round($amount * 100),
                ]
            );

            return [
                "success" => ($refundResponse["success"] ?? false),
                "message" => $refundResponse["success"] ? "تم استرداد المبلغ بنجاح" : "فشل استرداد المبلغ",
            ];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "خطأ في استرداد المبلغ"];
        }
    }

    private function apiRequest(string $method, string $url, array $data = [], array $headers = []): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        if ($method === "POST") {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $defaultHeaders = ["Content-Type: application/json"];
        $allHeaders = array_merge($defaultHeaders, $headers);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $allHeaders);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 200 && $httpCode < 300 && $response) {
            return json_decode($response, true) ?? [];
        }

        return [];
    }

    private function calculateHmac(array $data): string
    {
        $keys = ["amount_cents", "created_at", "currency", "error_occured", "has_parent_transaction",
                  "id", "integration_id", "is_3d_secure", "is_auth", "is_capture", "is_refunded",
                  "is_standalone_payment", "is_voided", "order", "owner", "pending", "source_data",
                  "success", "txn_id"];

        $concatenated = "";
        foreach ($keys as $key) {
            $value = $data[$key] ?? "";
            $concatenated .= $value;
        }

        return hash_hmac("sha512", $concatenated, $this->hmacSecret);
    }
}