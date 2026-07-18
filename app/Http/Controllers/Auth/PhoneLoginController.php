<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PhoneLoginController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show the login selection page
     */
    public function showSelection()
    {
        return view('auth.login-selection');
    }

    /**
     * Show the phone login form
     */
    public function showPhoneForm()
    {
        return view('auth.login-phone');
    }

    /**
     * Validate credentials and send OTP
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
            'password' => ['required', 'string'],
        ]);

        $phone = $request->phone;
        $password = $request->password;

        // Find user by phone
        $user = User::where('phone', $phone)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'phone' => 'بيانات الدخول غير صحيحة.',
            ]);
        }

        // Generate and send OTP
        $this->otpService->generate($phone, 'login');

        // Store user ID in session for OTP verification
        session(['login_user_id' => $user->id]);

        return redirect()->route('login.phone.verify', ['phone' => $phone])
            ->with('success', 'تم إرسال رمز التحقق إلى هاتفك.');
    }

    /**
     * Show OTP verification form
     */
    public function showVerifyForm(Request $request)
    {
        $phone = $request->query('phone');
        
        if (!$phone || !session('login_user_id')) {
            return redirect()->route('login.phone');
        }

        return view('auth.login-phone-verify', compact('phone'));
    }

    /**
     * Verify OTP and complete login
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $phone = $request->phone;
        $otp = $request->otp;

        if (!$this->otpService->verify($phone, $otp, 'login')) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.']);
        }

        // Get user from session
        $userId = session('login_user_id');
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login.phone');
        }

        // Login the user
        Auth::login($user, $request->boolean('remember'));

        // Clear session
        session()->forget('login_user_id');

        // Regenerate session
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', 'تم تسجيل الدخول بنجاح!');
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $phone = $request->phone;

        $this->otpService->generate($phone, 'login');

        return back()->with('success', 'تم إعادة إرسال رمز التحقق.');
    }
}
