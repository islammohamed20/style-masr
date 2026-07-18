<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PhoneRegistrationController extends Controller
{
    protected OtpService $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show the phone registration selection page
     */
    public function showSelection()
    {
        return view('auth.register-selection');
    }

    /**
     * Show the phone verification form
     */
    public function showPhoneForm()
    {
        return view('auth.register-phone');
    }

    /**
     * Send OTP to phone
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'],
        ]);

        $phone = $request->phone;

        // Check if phone already exists
        if (User::where('phone', $phone)->exists()) {
            return back()->withErrors(['phone' => 'رقم الهاتف مسجل بالفعل. يرجى تسجيل الدخول.']);
        }

        // Generate and send OTP
        $this->otpService->generate($phone, 'registration');

        return redirect()->route('register.phone.verify', ['phone' => $phone])
            ->with('success', 'تم إرسال رمز التحقق إلى هاتفك.');
    }

    /**
     * Show OTP verification form
     */
    public function showVerifyForm(Request $request)
    {
        $phone = $request->query('phone');
        
        if (!$phone) {
            return redirect()->route('register.phone');
        }

        return view('auth.register-phone-verify', compact('phone'));
    }

    /**
     * Verify OTP and show registration form
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'otp' => ['required', 'string', 'digits:6'],
        ]);

        $phone = $request->phone;
        $otp = $request->otp;

        if (!$this->otpService->verify($phone, $otp, 'registration')) {
            return back()->withErrors(['otp' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.']);
        }

        // Store verified phone in session
        session(['verified_phone' => $phone]);

        return redirect()->route('register.phone.complete');
    }

    /**
     * Show complete registration form
     */
    public function showCompleteForm()
    {
        if (!session('verified_phone')) {
            return redirect()->route('register.phone');
        }

        $phone = session('verified_phone');

        return view('auth.register-phone-complete', compact('phone'));
    }

    /**
     * Complete registration
     */
    public function complete(Request $request)
    {
        if (!session('verified_phone')) {
            return redirect()->route('register.phone');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $phone = session('verified_phone');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $phone,
            'password' => Hash::make($request->password),
            'phone_verified_at' => now(),
        ]);

        Auth::login($user);

        // Clear session
        session()->forget('verified_phone');

        return redirect()->route('notification.preferences')->with('success', 'تم إنشاء حسابك بنجاح!');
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

        $this->otpService->generate($phone, 'registration');

        return back()->with('success', 'تم إعادة إرسال رمز التحقق.');
    }
}
