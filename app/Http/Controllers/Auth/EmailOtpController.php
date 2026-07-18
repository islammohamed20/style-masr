<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailOtpController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show email OTP verification form for registration
     */
    public function showRegisterVerifyForm(Request $request)
    {
        $email = $request->query('email');

        if (!$email || !session('register_email')) {
            return redirect()->route('register');
        }

        return view('auth.register-email-verify', compact('email'));
    }

    /**
     * Verify email OTP for registration
     */
    public function verifyRegisterOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $email = $request->email;

        if (!$this->otpService->verifyForEmail($email, $request->otp, 'registration')) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.']);
        }

        $userId = session('register_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('register')
                ->withErrors(['email' => 'حدث خطأ، يرجى المحاولة مرة أخرى.']);
        }

        Auth::login($user);

        session()->forget(['register_email', 'register_user_id']);
        $request->session()->regenerate();

        return redirect()->route('notification.preferences')->with('success', 'تم إنشاء حسابك بنجاح!');
    }

    /**
     * Resend registration OTP
     */
    public function resendRegisterOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $this->otpService->generateForEmail($request->email, 'registration');

        return back()->with('success', 'تم إعادة إرسال رمز التحقق إلى بريدك الإلكتروني.');
    }

    /**
     * Show email OTP verification form for login
     */
    public function showLoginVerifyForm(Request $request)
    {
        $email = $request->query('email');

        if (!$email || !session('login_email_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.login-email-verify', compact('email'));
    }

    /**
     * Verify email OTP for login
     */
    public function verifyLoginOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $email = $request->email;

        if (!$this->otpService->verifyForEmail($email, $request->otp, 'login')) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.']);
        }

        $userId = session('login_email_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login');
        }

        Auth::login($user, $request->boolean('remember'));

        session()->forget('login_email_user_id');
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'تم تسجيل الدخول بنجاح!');
    }

    /**
     * Resend login OTP
     */
    public function resendLoginOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $this->otpService->generateForEmail($request->email, 'login');

        return back()->with('success', 'تم إعادة إرسال رمز التحقق إلى بريدك الإلكتروني.');
    }
}
