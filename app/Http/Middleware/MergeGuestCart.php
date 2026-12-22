<?php

namespace App\Http\Middleware;

use App\Services\CartService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Moves the cart a visitor filled as a guest into their account.
 *
 * This runs on the first request after sign-in instead of on the Login event:
 * the email form signs the user in just to check the password, then signs them
 * out until the OTP is confirmed, and that must not touch the cart.
 */
class MergeGuestCart
{
    public function __construct(protected CartService $cartService) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->session()->has(CartService::GUEST_CART_KEY)) {
            try {
                $this->cartService->mergeGuestCart($request->user());
            } catch (\Throwable $e) {
                // Keep the session key so the next request tries again.
                report($e);
            }
        }

        return $next($request);
    }
}
