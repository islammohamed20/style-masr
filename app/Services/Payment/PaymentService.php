<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class PaymentService
{
    /** Every method the store knows, with the admin setting that switches it on. */
    public const METHODS = [
        'cod' => 'payment_cod_enabled',
        'paymob' => 'payment_paymob_enabled',
        'fawry' => 'payment_fawry_enabled',
    ];

    private array $gateways = [];

    public function __construct()
    {
        $this->gateways = [
            'paymob' => app(PaymobService::class),
            'fawry' => app(FawryService::class),
        ];
    }

    /** The methods a customer can really pay with now. Everything the storefront shows or accepts comes from here. */
    public function availableMethods(): array
    {
        return array_values(array_filter(array_keys(self::METHODS), $this->isAvailable(...)));
    }

    public function isAvailable(?string $method): bool
    {
        return isset(self::METHODS[$method])
            && $this->isSwitchedOn($method)
            && $this->gateway($method)?->unavailableReason((bool) Auth::user()?->is_admin) === null;
    }

    /** Cash on delivery is on unless switched off; the others are off until switched on. */
    private function isSwitchedOn(string $method): bool
    {
        return (bool) Setting::get(self::METHODS[$method], $method === 'cod');
    }

    /** Why customers don't see a method, or null when they do. For the admin settings page. */
    public function hiddenReason(string $method): ?string
    {
        return $this->gateway($method)?->unavailableReason() ?? ($this->isSwitchedOn($method) ? null : 'switched_off');
    }

    public function gateway(?string $method): ?PaymentGatewayInterface
    {
        return $this->gateways[$method] ?? null;
    }

    public function processPayment(Order $order): array
    {
        $method = $order->payment_method;

        if ($method === 'cod') {
            return [
                'success' => true,
                'message' => 'تم إنشاء الطلب بنجاح. سيتم الدفع عند الاستلام.',
                'payment_url' => null,
            ];
        }

        $gateway = $this->gateway($method);

        if (! $gateway || ! $this->isAvailable($method)) {
            return ['success' => false, 'message' => 'طريقة الدفع غير متاحة'];
        }

        $orderData = [
            'order_number' => $order->order_number,
            'total' => $order->total,
            'first_name' => $order->first_name,
            'last_name' => $order->last_name,
            'phone' => $order->phone,
            'email' => $order->user?->email ?? '',
            'user_id' => $order->user_id,
            'governorate' => $order->governorate,
            'city' => $order->city,
            'area' => $order->area,
            'street_address' => $order->street_address,
            'building_number' => $order->building_number,
            'apartment_number' => $order->apartment_number,
            'floor_number' => $order->floor_number,
            'items' => $order->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'product_sku' => $item->product_sku,
                'product_name' => $item->product_name,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ])->toArray(),
        ];

        return $gateway->initiatePayment($orderData);
    }

    public function verifyCallback(string $method, array $data): array
    {
        $gateway = $this->gateway($method);
        if (! $gateway) {
            return ['success' => false, 'message' => 'طريقة الدفع غير مدعومة'];
        }

        return $gateway->verifyPayment($data);
    }

    public function refundPayment(string $method, string $transactionId, float $amount): array
    {
        $gateway = $this->gateway($method);
        if (! $gateway) {
            return ['success' => false, 'message' => 'طريقة الدفع غير مدعومة'];
        }

        return $gateway->refundPayment($transactionId, $amount);
    }
}
