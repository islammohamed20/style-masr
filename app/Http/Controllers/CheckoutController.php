<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\GuestCheckoutService;
use App\Services\Payment\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    private const ADDRESS_FIELDS = [
        'first_name', 'last_name', 'phone', 'governorate', 'city', 'area', 'street_address',
        'building_number', 'floor_number', 'apartment_number', 'landmark',
    ];

    public function __construct(
        protected CheckoutService $checkoutService,
        protected PaymentService $paymentService,
        protected CartService $cartService,
        protected GuestCheckoutService $guestCheckout
    ) {}

    public function index()
    {
        $cart = $this->currentCart();

        if (!$cart) {
            return $this->emptyCart();
        }

        $addresses = Auth::user()?->addresses ?? collect();
        $defaultAddress = $addresses->where("is_default", true)->first() ?? $addresses->first();

        // Prepare JSON data for JavaScript
        $addressesJson = json_encode($addresses->keyBy('id')->map->only(self::ADDRESS_FIELDS)->toArray(), JSON_HEX_TAG);
        $defaultAddressJson = json_encode($defaultAddress?->only(self::ADDRESS_FIELDS), JSON_HEX_TAG);

        // What the customer already typed, when they come back to fix something.
        $previous = old() ?: (Auth::check() ? [] : session(GuestCheckoutService::SESSION_KEY . '.data', []));

        $paymentMethods = $this->paymentService->availableMethods();

        return view("checkout.index", compact("cart", "addresses", "defaultAddress", "addressesJson", "defaultAddressJson", "previous", "paymentMethods"));
    }

    /**
     * Sign in from checkout, then come back to it.
     */
    public function signIn(): RedirectResponse
    {
        redirect()->setIntendedUrl(route('checkout.index'));

        return redirect()->route('login');
    }

    public function store(CheckoutRequest $request)
    {
        $cart = $this->currentCart();

        if (!$cart) {
            return $this->emptyCart();
        }

        $data = $request->validated();

        if (Auth::check()) {
            return $this->placeOrder($data, $cart);
        }

        if (!$this->guestCheckout->sendCode($data['email'], $request->ip())) {
            return back()->withInput()->withErrors(['email' => __('messages.ui.co_too_many_codes')]);
        }

        session([GuestCheckoutService::SESSION_KEY => [
            'data' => $data,
            'cart' => $this->fingerprint($cart),
            'sent_at' => now()->timestamp,
        ]]);

        return redirect()->route('checkout.verify');
    }

    public function showVerify()
    {
        $pending = session(GuestCheckoutService::SESSION_KEY);
        $cart = $this->currentCart();

        if (!$pending || !$cart) {
            return redirect()->route('checkout.index');
        }

        $shipping = $this->checkoutService->calculateShipping($pending['data']['governorate'], $cart->subtotal);

        return view('checkout.verify', [
            'email' => $pending['data']['email'],
            'total' => $cart->subtotal - $cart->discount + $shipping,
            'resendIn' => max(0, 60 - (now()->timestamp - $pending['sent_at'])),
        ]);
    }

    public function verify(Request $request)
    {
        // Phones may type Arabic digits, and people paste codes with spaces.
        $code = strtr((string) $request->input('code'), array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩'), range(0, 9)));
        $request->merge(['code' => preg_replace('/\D/', '', $code)]);
        $request->validate(['code' => ['required', 'digits:6']], ['code.*' => __('messages.ui.co_code_invalid')]);

        $pending = session(GuestCheckoutService::SESSION_KEY);
        $cart = $this->currentCart();

        if (!$pending || !$cart) {
            return redirect()->route('checkout.index');
        }

        // The customer must get exactly the order they reviewed.
        if ($pending['cart'] !== $this->fingerprint($cart)) {
            return redirect()->route('checkout.index')->withErrors(['cart' => __('messages.ui.co_cart_changed')]);
        }

        $data = $pending['data'];

        if ($this->guestCheckout->tooManyAttempts($data['email'])) {
            return back()->withErrors(['code' => __('messages.ui.co_too_many_attempts')]);
        }

        if (!$this->guestCheckout->verifyCode($data['email'], $request->input('code'))) {
            return back()->withErrors(['code' => __('messages.ui.co_code_invalid')]);
        }

        $user = $this->guestCheckout->accountFor($data['email'], $data);

        if (!$user) {
            session()->forget(GuestCheckoutService::SESSION_KEY);

            return redirect()->route('checkout.index')->withErrors(['email' => __('messages.ui.co_email_blocked')]);
        }

        Auth::login($user);
        session()->forget(GuestCheckoutService::SESSION_KEY);

        // Order the guest cart itself: an older cart saved in the account must not slip into it.
        return $this->placeOrder($data, $cart);
    }

    public function resend(Request $request): RedirectResponse
    {
        $pending = session(GuestCheckoutService::SESSION_KEY);

        if (!$pending) {
            return redirect()->route('checkout.index');
        }

        if (now()->timestamp - $pending['sent_at'] < 60) {
            return back();
        }

        if (!$this->guestCheckout->sendCode($pending['data']['email'], $request->ip())) {
            return back()->withErrors(['code' => __('messages.ui.co_too_many_codes')]);
        }

        session([GuestCheckoutService::SESSION_KEY . '.sent_at' => now()->timestamp]);

        return back()->with('status', __('messages.ui.co_code_resent'));
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view("checkout.success", compact("order"));
    }

    private function placeOrder(array $data, Cart $cart): RedirectResponse
    {
        // It may have been switched off, or the gateway gone down, while the customer typed the email code.
        if (!$this->paymentService->isAvailable($data["payment_method"])) {
            return redirect()->route("checkout.index")->withInput($data)
                ->withErrors(["payment_method" => __("messages.ui.pay_unavailable")]);
        }

        $result = $this->checkoutService->processCheckout($data, $cart);

        if ($result instanceof Order) {
            if ($result->payment_method !== "cod") {
                $payment = $this->paymentService->processPayment($result);
                if (!empty($payment["payment_url"])) {
                    return redirect()->away($payment["payment_url"]);
                }

                // The order is saved but nothing was charged; the page says so.
                $result->update(["payment_status" => "failed"]);
                return redirect()->route("checkout.success", $result);
            }
            return redirect()->route("checkout.success", $result)->with("success", __("messages.ui.order_created"));
        }

        return redirect()->route("checkout.index")->withInput($data)
            ->with("error", __("messages.ui.order_error"));
    }

    /** The visitor's cart ready for checkout, or null if there is nothing in it. */
    private function currentCart(): ?Cart
    {
        $cart = $this->cartService->findCart()?->load(["items.product.primaryImage", "items.variant", "coupon"]);

        return $cart && $cart->items->isNotEmpty() ? $cart : null;
    }

    private function emptyCart(): RedirectResponse
    {
        return redirect()->route("cart.index")->with("error", __("messages.ui.cart_is_empty"));
    }

    private function fingerprint(Cart $cart): string
    {
        return md5(json_encode([
            $cart->id, (string) $cart->subtotal, (string) $cart->discount,
            $cart->items->map(fn ($i) => [$i->id, $i->quantity])->sort()->values(),
        ]));
    }
}
