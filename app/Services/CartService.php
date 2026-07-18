<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;

class CartService extends BaseService
{
    public function getOrCreateCart(): Cart
    {
        if (Auth::check()) {
            $cart = Cart::where("user_id", Auth::id())->first();
        } else {
            $sessionId = session()->getId();
            $cart = Cart::where("session_id", $sessionId)->first();
        }

        if (!$cart) {
            $cart = Cart::create([
                "user_id" => Auth::id(),
                "session_id" => Auth::check() ? null : session()->getId(),
                "subtotal" => 0,
                "discount" => 0,
                "total" => 0,
                "expires_at" => now()->addDays(7),
            ]);
        }

        return $cart;
    }

    public function addItem(Product $product, int $quantity, ?ProductVariant $variant = null, array $options = []): array
    {
        $cart = $this->getOrCreateCart();

        $color = $options['color'] ?? null;
        $size = $options['size'] ?? null;

        $cartItem = $cart->items()
            ->where("product_id", $product->id)
            ->where("product_variant_id", $variant?->id)
            ->where("is_shein", false)
            ->where("shein_color", $color)
            ->first();

        $price = $variant ? $variant->final_price : $product->final_price;

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->subtotal = $cartItem->quantity * $price;
            $cartItem->save();
        } else {
            $cartItem = $cart->items()->create([
                "product_id" => $product->id,
                "product_variant_id" => $variant?->id,
                "quantity" => $quantity,
                "price" => $price,
                "subtotal" => $price * $quantity,
                "is_shein" => false,
                "shein_color" => $color,
                "shein_size" => $size,
            ]);
        }

        $this->updateTotals($cart);
        $cart->refresh();

        return $this->successResponse("تم إضافة المنتج إلى السلة", [
            "cart_count" => $cart->items()->sum("quantity"),
            "cart" => $cart,
        ]);
    }

    /**
     * Add Shein product to cart
     */
    public function addSheinItem(string $itemId, string $name, float $price, string $image, string $url, int $quantity = 1, ?string $color = null, ?string $colorImage = null, ?string $size = null): array
    {
        $cart = $this->getOrCreateCart();

        // Check if same item with same color and size exists
        $cartItem = $cart->items()
            ->where("shein_item_id", $itemId)
            ->where("is_shein", true)
            ->where("shein_color", $color)
            ->where("shein_size", $size)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->subtotal = $cartItem->quantity * $price;
            $cartItem->save();
        } else {
            $cartItem = $cart->items()->create([
                "product_id" => null,
                "product_variant_id" => null,
                "quantity" => $quantity,
                "price" => $price,
                "subtotal" => $price * $quantity,
                "is_shein" => true,
                "shein_item_id" => $itemId,
                "shein_name" => $name,
                "shein_image" => $image,
                "shein_url" => $url,
                "shein_color" => $color,
                "shein_color_image" => $colorImage,
                "shein_size" => $size,
            ]);
        }

        $this->updateTotals($cart);
        $cart->refresh();

        return $this->successResponse("تم إضافة المنتج إلى السلة", [
            "cart_count" => $cart->items()->sum("quantity"),
            "cart" => $cart,
        ]);
    }

    public function updateItemQuantity(CartItem $cartItem, int $quantity): array
    {
        $cartItem->quantity = $quantity;
        $cartItem->subtotal = $cartItem->price * $quantity;
        $cartItem->save();

        $this->updateTotals($cartItem->cart);

        return $this->successResponse("تم تحديث السلة");
    }

    public function removeItem(CartItem $cartItem): array
    {
        $cart = $cartItem->cart;
        $cartItem->delete();
        $this->updateTotals($cart);

        return $this->successResponse("تم حذف المنتج من السلة");
    }

    public function clearCart(): array
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->delete();
        $cart->update(["subtotal" => 0, "discount" => 0, "total" => 0, "coupon_id" => null]);

        return $this->successResponse("تم تفريغ السلة");
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->getOrCreateCart();
        $coupon = \App\Models\Coupon::where("code", strtoupper(trim($code)))->first();

        if (!$coupon || !$coupon->isValid()) {
            return $this->errorResponse("كود الخصم غير صالح أو منتهي الصلاحية");
        }

        if ($coupon->min_order_amount && $cart->subtotal < $coupon->min_order_amount) {
            return $this->errorResponse("الحد الأدنى للطلب هو " . number_format($coupon->min_order_amount) . " ج.م");
        }

        $cart->update(["coupon_id" => $coupon->id]);
        $this->updateTotals($cart);
        $cart->refresh();

        return $this->successResponse("تم تطبيق كود الخصم بنجاح", [
            "discount" => $cart->discount,
        ]);
    }

    public function removeCoupon(): array
    {
        $cart = $this->getOrCreateCart();
        $cart->update(["coupon_id" => null, "discount" => 0, "total" => $cart->subtotal]);

        return $this->successResponse("تم إلغاء كود الخصم");
    }

    /**
     * Authorize that the CartItem belongs to the current user's cart
     * Prevent IDOR attacks on cart item operations
     */
    public function authorizeCartItem(CartItem $cartItem): void
    {
        $currentCart = $this->getOrCreateCart();
        if ($cartItem->cart_id !== $currentCart->id) {
            abort(403, 'عملية غير مصرح بها');
        }
    }

    public function updateTotals(Cart $cart): void
    {
        $subtotal = $cart->items()->sum("subtotal");
        $discount = 0;

        if ($cart->coupon && $cart->coupon->isValid()) {
            if ($cart->coupon->type === "percentage") {
                $discount = ($subtotal * $cart->coupon->value) / 100;
                if ($cart->coupon->max_discount_amount) {
                    $discount = min($discount, $cart->coupon->max_discount_amount);
                }
            } else {
                $discount = $cart->coupon->value;
            }
        }

        $cart->update([
            "subtotal" => $subtotal,
            "discount" => $discount,
            "total" => max(0, $subtotal - $discount),
        ]);
    }
}