<?php

namespace App\Services\Payment;

class FawryService implements PaymentGatewayInterface
{
    private string $merchantCode;
    private string $securityKey;
    private string $baseUrl;
    private bool $isLive;

    public function __construct()
    {
        $this->merchantCode = (string) config("services.fawry.merchant_code");
        $this->securityKey = (string) config("services.fawry.security_key");
        $this->isLive = (bool) config("services.fawry.live");
        $this->baseUrl = $this->isLive
            ? "https://www.atfawry.com/ECommerceWeb/Fawry/payments"
            : "https://atfawry.fawrystaging.com/ECommerceWeb/Fawry/payments";
    }

    /**
     * This integration was never finished: initiatePayment() builds a request but
     * doesn't send it to Fawry, and the callback signature isn't Fawry's. Keys alone
     * can't make it work, so it stays hidden until that is written.
     */
    public function unavailableReason(bool $forAdmin = false): ?string
    {
        return "not_built";
    }

    public function initiatePayment(array $orderData): array
    {
        try {
            $merchantRefNum = $orderData["order_number"] ?? uniqid("SM-");
            $amount = $orderData["total"];
            $timestamp = now()->timestamp;

            $signature = $this->calculateSignature(
                $this->merchantCode,
                $merchantRefNum,
                $orderData["items"] ?? [],
                $amount,
                $timestamp
            );

            $chargeRequest = [
                "merchantCode" => $this->merchantCode,
                "merchantRefNum" => $merchantRefNum,
                "customerProfileId" => $orderData["user_id"] ?? uniqid(),
                "customerName" => ($orderData["first_name"] ?? "") . " " . ($orderData["last_name"] ?? ""),
                "customerMobile" => $orderData["phone"] ?? "",
                "customerEmail" => $orderData["email"] ?? "",
                "amount" => $amount,
                "currencyCode" => "EGP",
                "language" => "ar-eg",
                "chargeItems" => $this->buildChargeItems($orderData["items"] ?? []),
                "signature" => $signature,
                "timestamp" => $timestamp,
                "description" => "طلب من Style Masr - " . $merchantRefNum,
            ];

            $statusUrl = $this->baseUrl . "/charge";
            $redirectUrl = $this->baseUrl . "/load";

            return [
                "success" => true,
                "payment_url" => $redirectUrl,
                "charge_request" => $chargeRequest,
                "merchant_ref_num" => $merchantRefNum,
                "status_url" => $statusUrl,
            ];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "حدث خطأ في بوابة فوري: " . $e->getMessage()];
        }
    }

    public function verifyPayment(array $paymentData): array
    {
        try {
            $merchantRefNum = $paymentData["merchantRefNum"] ?? "";
            $signature = (string) ($paymentData["signature"] ?? "");

            // Without a secret anyone could compute the signature.
            if ($this->securityKey === "") {
                return ["success" => false, "message" => "بوابة فوري غير مفعلة"];
            }

            $expectedSignature = hash("sha256", $this->merchantCode . $merchantRefNum . $this->securityKey);

            if (!hash_equals($expectedSignature, $signature)) {
                return ["success" => false, "message" => "توقيع غير صالح"];
            }

            $statusCode = $paymentData["paymentStatus"] ?? "";
            $isPaid = $statusCode === "PAID" || $statusCode === "PAYMENT_SUCCESS";

            return [
                "success" => $isPaid,
                "transaction_id" => $paymentData["fawryRefNumber"] ?? "",
                "order_number" => $merchantRefNum,
                "reference_number" => $paymentData["referenceNumber"] ?? "",
                "status" => $isPaid ? "paid" : "failed",
                "amount" => $paymentData["paymentAmount"] ?? 0,
                "message" => $isPaid ? "تم الدفع بنجاح عبر فوري" : "الدفع لم يكتمل",
            ];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "خطأ في التحقق من الدفع عبر فوري"];
        }
    }

    public function refundPayment(string $transactionId, float $amount): array
    {
        try {
            $merchantRefNum = $transactionId;
            $timestamp = now()->timestamp;

            $signature = $this->calculateRefundSignature(
                $this->merchantCode,
                $merchantRefNum,
                $amount,
                $timestamp
            );

            $refundRequest = [
                "merchantCode" => $this->merchantCode,
                "merchantRefNum" => $merchantRefNum,
                "amount" => $amount,
                "signature" => $signature,
                "timestamp" => $timestamp,
            ];

            return [
                "success" => true,
                "message" => "تم تقديم طلب الاسترداد بنجاح",
                "refund_data" => $refundRequest,
            ];

        } catch (\Exception $e) {
            return ["success" => false, "message" => "خطأ في استرداد المبلغ عبر فوري"];
        }
    }

    private function calculateSignature(string $merchantCode, string $merchantRefNum, array $items, float $amount, int $timestamp): string
    {
        $chargeItems = "";
        foreach ($items as $item) {
            $chargeItems .= $item["itemId"] . $item["quantity"] . $item["price"];
        }
        return hash("sha256", $merchantCode . $merchantRefNum . $chargeItems . $amount . $timestamp . $this->securityKey);
    }

    private function calculateRefundSignature(string $merchantCode, string $merchantRefNum, float $amount, int $timestamp): string
    {
        return hash("sha256", $merchantCode . $merchantRefNum . $amount . $timestamp . $this->securityKey);
    }

    private function buildChargeItems(array $items): array
    {
        $chargeItems = [];
        foreach ($items as $item) {
            $chargeItems[] = [
                "itemId" => $item["product_sku"] ?? $item["product_id"] ?? "ITEM",
                "description" => $item["product_name"] ?? "Product",
                "price" => (float) ($item["price"] ?? 0),
                "quantity" => (int) ($item["quantity"] ?? 1),
            ];
        }
        return $chargeItems;
    }
}