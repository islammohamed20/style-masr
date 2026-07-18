<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\Payment\PaymentService;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService,
        protected PaymentService $paymentService
    ) {}

    public function index()
    {
        $cart = Cart::where("user_id", Auth::id())
            ->with(["items.product", "items.variant", "coupon"])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()->route("cart.index")->with("error", "السلة فارغة");
        }

        $addresses = Auth::user()->addresses;
        $defaultAddress = $addresses->where("is_default", true)->first() ?? $addresses->first();

        // Prepare JSON data for JavaScript
        $addressesJson = json_encode($addresses->keyBy('id')->map(function($a) {
            return [
                'first_name'       => $a->first_name,
                'last_name'        => $a->last_name,
                'phone'            => $a->phone,
                'governorate'      => $a->governorate,
                'city'             => $a->city,
                'area'             => $a->area,
                'street_address'   => $a->street_address,
                'building_number'  => $a->building_number,
                'floor_number'     => $a->floor_number,
                'apartment_number' => $a->apartment_number,
                'landmark'         => $a->landmark,
            ];
        })->toArray());

        $defaultAddressJson = $defaultAddress ? json_encode([
            'first_name'       => $defaultAddress->first_name,
            'last_name'        => $defaultAddress->last_name,
            'phone'            => $defaultAddress->phone,
            'governorate'      => $defaultAddress->governorate,
            'city'             => $defaultAddress->city,
            'area'             => $defaultAddress->area,
            'street_address'   => $defaultAddress->street_address,
            'building_number'  => $defaultAddress->building_number,
            'floor_number'     => $defaultAddress->floor_number,
            'apartment_number' => $defaultAddress->apartment_number,
            'landmark'         => $defaultAddress->landmark,
        ]) : 'null';

        return view("checkout.index", compact("cart", "addresses", "defaultAddress", "addressesJson", "defaultAddressJson"));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = Cart::where("user_id", Auth::id())
            ->with(["items.product", "items.variant", "coupon"])
            ->firstOrFail();

        $result = $this->checkoutService->processCheckout($request->validated(), $cart);

        if ($result instanceof Order) {
            if ($result->payment_method !== "cod") {
                $payment = $this->paymentService->processPayment($result);
                if (!empty($payment["payment_url"])) {
                    return redirect()->away($payment["payment_url"]);
                }
            }
            return redirect()->route("checkout.success", $result)->with("success", "تم إنشاء الطلب بنجاح");
        }

        return redirect()->back()->with("error", $result["message"] ?? "حدث خطأ أثناء إنشاء الطلب");
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view("checkout.success", compact("order"));
    }
}