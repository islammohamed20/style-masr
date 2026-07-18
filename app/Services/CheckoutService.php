<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Setting;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutService extends BaseService
{
    public function processCheckout(array $data, Cart $cart): Order|array
    {
        if ($cart->items->isEmpty()) {
            return $this->errorResponse("السلة فارغة");
        }

        DB::beginTransaction();

        try {
            $orderNumber = "ORD-" . now()->format("Ymd") . "-" . strtoupper(substr(uniqid(), -6));

            $shippingCost = $this->calculateShipping($data["governorate"], $cart->subtotal);

            $order = Order::create([
                "order_number" => $orderNumber,
                "user_id" => Auth::id(),
                "coupon_id" => $cart->coupon_id,
                "first_name" => $data["first_name"],
                "last_name" => $data["last_name"],
                "phone" => $data["phone"],
                "governorate" => $data["governorate"],
                "city" => $data["city"],
                "area" => $data["area"],
                "street_address" => $data["street_address"],
                "building_number" => $data["building_number"] ?? null,
                "floor_number" => $data["floor_number"] ?? null,
                "apartment_number" => $data["apartment_number"] ?? null,
                "landmark" => $data["landmark"] ?? null,
                "subtotal" => $cart->subtotal,
                "discount" => $cart->discount,
                "discount_code" => $cart->coupon?->code,
                "shipping_cost" => $shippingCost,
                "tax" => 0,
                "total" => $cart->subtotal - $cart->discount + $shippingCost,
                "status" => "pending",
                "payment_method" => $data["payment_method"],
                "payment_status" => $data["payment_method"] === "cod" ? "pending" : "pending",
                "customer_notes" => $data["customer_notes"] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $variantDetails = $item->variant?->attributes ?? null;

                if ($item->is_shein) {
                    $variantDetails = array_filter([
                        'color' => $item->shein_color,
                        'size' => $item->shein_size,
                    ]);
                } elseif (!$variantDetails && ($item->shein_color || $item->shein_size)) {
                    $variantDetails = array_filter([
                        'color' => $item->shein_color,
                        'size' => $item->shein_size,
                    ]);
                }

                $order->items()->create([
                    "product_id" => $item->product_id,
                    "product_variant_id" => $item->product_variant_id,
                    "product_name" => $item->is_shein ? $item->shein_name : $item->product->name_ar,
                    "product_sku" => $item->is_shein
                        ? ($item->shein_item_id ? 'SHEIN-' . $item->shein_item_id : null)
                        : ($item->variant?->sku ?? $item->product->sku),
                    "variant_details" => $variantDetails ?: null,
                    "quantity" => $item->quantity,
                    "price" => $item->price,
                    "subtotal" => $item->subtotal,
                    "shein_url" => $item->is_shein ? $item->shein_url : null,
                ]);

                if ($item->is_shein) {
                    if ($item->product) {
                        $item->product->increment("sales_count", $item->quantity);
                    }
                } else {
                    if ($item->variant) {
                        $item->variant->decrement("stock_quantity", $item->quantity);
                    } else {
                        $item->product->decrement("stock_quantity", $item->quantity);
                    }
                    $item->product->increment("sales_count", $item->quantity);
                }
            }

            if ($cart->coupon) {
                $cart->coupon->increment("used_count");
                $cart->coupon->usages()->create([
                    "user_id" => Auth::id(),
                    "order_id" => $order->id,
                    "discount_amount" => $cart->discount,
                ]);
            }

            $cart->items()->delete();
            $cart->delete();

            DB::commit();

            try {
                app(WhatsAppService::class)->sendByEvent('order.created', $order->phone, [
                    'customer_name' => $order->first_name . ' ' . $order->last_name,
                    'order_number' => $order->order_number,
                    'total' => number_format((float) $order->total, 2),
                ]);
            } catch (\Throwable $e) {
                Log::channel('whatsapp')->warning('Failed to send WhatsApp order confirmation', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);
            }

            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse("حدث خطأ أثناء إنشاء الطلب. يرجى المحاولة مرة أخرى.");
        }
    }

    public function calculateShipping(string $governorate, float $subtotal = 0): float
    {
        $freeShippingThreshold = Setting::get('free_shipping_threshold', 500);

        if ($freeShippingThreshold > 0 && $subtotal >= $freeShippingThreshold) {
            return 0;
        }

        $cairo = ["القاهرة", "الجيزة", "القليوبية"];
        return in_array($governorate, $cairo)
            ? (float) Setting::get('cairo_shipping_cost', 80)
            : (float) Setting::get('other_governorates_shipping_cost', 110);
    }

    public static function generateOrderNumber(): string
    {
        return "ORD-" . now()->format("Ymd") . "-" . strtoupper(substr(uniqid(), -6));
    }
}