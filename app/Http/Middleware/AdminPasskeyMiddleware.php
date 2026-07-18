<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminPasskeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Skip if not authenticated or not admin
        if (!$user || !$user->is_admin) {
            return $next($request);
        }

        // Skip if user has no passkeys registered
        if ($user->passkeys->isEmpty()) {
            return $next($request);
        }

        // Check if passkey was verified in this session
        if ($request->session()->get('admin.passkey_verified') === true) {
            // Verify session ID matches to prevent session fixation
            if ($user->admin_session_id === $request->session()->getId()) {
                return $next($request);
            }
        }

        // Redirect to passkey challenge
        return redirect()->route('control-style.passkeys.challenge');
    }
}
