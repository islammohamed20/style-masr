<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartAddRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        $cart = $this->cartService->getOrCreateCart();
        $cart->load(["items.product.primaryImage", "items.product.activeVariants", "items.variant", "coupon"]);
        return view("cart.index", compact("cart"));
    }

    public function add(CartAddRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::findOrFail($request->variant_id) : null;

        $options = [];
        if ($request->selected_color) {
            $options['color'] = $request->selected_color;
        }
        if ($request->selected_size) {
            $options['size'] = $request->selected_size;
        }

        $result = $this->cartService->addItem($product, $request->quantity, $variant, $options);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()->back()->with("success", $result["message"]);
    }

    public function update(Request $request, \App\Models\CartItem $cartItem)
    {
        // IDOR Prevention: Verify ownership
        $this->cartService->authorizeCartItem($cartItem);
        
        $request->validate(["quantity" => "required|integer|min:1"]);
        $result = $this->cartService->updateItemQuantity($cartItem, $request->quantity);

        if ($request->expectsJson()) {
            $cart = $cartItem->cart->fresh(["items", "coupon"]);
            return response()->json([
                "success" => true,
                "subtotal_formatted" => number_format($cart->subtotal) . " ج.م",
                "discount_formatted" => number_format($cart->discount) . " ج.م",
                "total_formatted" => number_format($cart->total) . " ج.م",
                "item_subtotal_formatted" => number_format($cartItem->fresh()->subtotal) . " ج.م",
            ]);
        }

        return redirect()->back()->with("success", $result["message"]);
    }

    public function remove(\App\Models\CartItem $cartItem)
    {
        // IDOR Prevention: Verify ownership
        $this->cartService->authorizeCartItem($cartItem);
        
        $this->cartService->removeItem($cartItem);
        return redirect()->back()->with("success", "تم حذف المنتج من السلة");
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(["code" => "required|string"]);
        $result = $this->cartService->applyCoupon($request->code);

        $cart = $this->cartService->getOrCreateCart();

        return response()->json([
            "success" => $result["success"],
            "message" => $result["message"],
            "subtotal_formatted" => number_format($cart->subtotal) . " ج.م",
            "discount_formatted" => number_format($cart->discount) . " ج.م",
            "total_formatted" => number_format($cart->total) . " ج.م",
        ]);
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();
        $cart = $this->cartService->getOrCreateCart();

        return response()->json([
            "success" => true,
            "subtotal_formatted" => number_format($cart->subtotal) . " ج.م",
            "discount_formatted" => "0 ج.م",
            "total_formatted" => number_format($cart->total) . " ج.م",
        ]);
    }

    public function clear()
    {
        $this->cartService->clearCart();
        return redirect()->back()->with("success", "تم تفريغ السلة");
    }
}