<?php

namespace App\Services\Payment;

use App\Models\Order;

class PaymentService
{
    private array $gateways = [];

    public function __construct()
    {
        $this->gateways = [
            "paymob" => app(PaymobService::class),
            "fawry" => app(FawryService::class),
        ];
    }

    public function gateway(?string $method): ?PaymentGatewayInterface
    {
        return $this->gateways[$method] ?? null;
    }

    public function processPayment(Order $order): array
    {
        $method = $order->payment_method;

        if ($method === "cod") {
            return [
                "success" => true,
                "message" => "تم إنشاء الطلب بنجاح. سيتم الدفع عند الاستلام.",
                "payment_url" => null,
            ];
        }

        $gateway = $this->gateway($method);

        if (!$gateway) {
            return ["success" => false, "message" => "طريقة الدفع غير مدعومة"];
        }

        $orderData = [
            "order_number" => $order->order_number,
            "total" => $order->total,
            "first_name" => $order->first_name,
            "last_name" => $order->last_name,
            "phone" => $order->phone,
            "email" => $order->user?->email ?? "",
            "user_id" => $order->user_id,
            "governorate" => $order->governorate,
            "city" => $order->city,
            "area" => $order->area,
            "street_address" => $order->street_address,
            "building_number" => $order->building_number,
            "apartment_number" => $order->apartment_number,
            "floor_number" => $order->floor_number,
            "items" => $order->items->map(fn($item) => [
                "product_id" => $item->product_id,
                "product_sku" => $item->product_sku,
                "product_name" => $item->product_name,
                "quantity" => $item->quantity,
                "price" => $item->price,
            ])->toArray(),
        ];

        return $gateway->initiatePayment($orderData);
    }

    public function verifyCallback(string $method, array $data): array
    {
        if ($method === "cod") {
            return ["success" => true, "status" => "paid"];
        }

        $gateway = $this->gateway($method);
        if (!$gateway) {
            return ["success" => false, "message" => "طريقة الدفع غير مدعومة"];
        }

        return $gateway->verifyPayment($data);
    }

    public function refundPayment(string $method, string $transactionId, float $amount): array
    {
        $gateway = $this->gateway($method);
        if (!$gateway) {
            return ["success" => false, "message" => "طريقة الدفع غير مدعومة"];
        }

        return $gateway->refundPayment($transactionId, $amount);
    }
}