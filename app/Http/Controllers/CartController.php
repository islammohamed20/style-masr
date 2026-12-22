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
        $product = Product::where('is_active', true)->where('status', 'published')->findOrFail($request->product_id);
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
                "subtotal_formatted" => money($cart->subtotal),
                "discount_formatted" => money($cart->discount),
                "total_formatted" => money($cart->total),
                "item_subtotal_formatted" => money($cartItem->fresh()->subtotal),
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
            "subtotal_formatted" => money($cart->subtotal),
            "discount_formatted" => money($cart->discount),
            "total_formatted" => money($cart->total),
        ]);
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();
        $cart = $this->cartService->getOrCreateCart();

        return response()->json([
            "success" => true,
            "subtotal_formatted" => money($cart->subtotal),
            "discount_formatted" => money(0),
            "total_formatted" => money($cart->total),
        ]);
    }

    public function clear()
    {
        $this->cartService->clearCart();
        return redirect()->back()->with("success", "تم تفريغ السلة");
    }
}