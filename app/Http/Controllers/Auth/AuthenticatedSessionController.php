<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Display the login view.
     */
    public function create(Request $request): View
    {
        // "?return=/product/x" sends the customer back after signing in; only same-site paths are accepted.
        $return = (string) $request->query('return', '');
        if (str_starts_with($return, '/') && !str_starts_with($return, '//') && !str_contains($return, '\\')) {
            $request->session()->put('url.intended', url($return));
        }

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Admins must login from /control-style/login only
        if (Auth::user()->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('control-style.login')
                ->withErrors(['email' => 'يجب تسجيل دخول المشرف من صفحة لوحة التحكم فقط.']);
        }

        // Send OTP to email instead of auto-login
        $email = $request->email;
        $userId = Auth::id();

        Auth::logout();

        $this->otpService->generateForEmail($email, 'login');

        session(['login_email_user_id' => $userId]);

        return redirect()->route('login.email.verify', ['email' => $email])
            ->with('success', 'تم إرسال رمز التحقق إلى بريدك الإلكتروني.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
