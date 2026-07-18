<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Passkey;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->where('is_admin', true)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['بيانات الدخول غير صحيحة'],
            ]);
        }

        // Check if 2FA is enabled
        if ($user->two_factor_enabled && $user->two_factor_secret) {
            session()->put('pending_auth_user_id', $user->id);
            return redirect()->route('control-style.2fa.verify');
        }

        Auth::login($user, $request->boolean('remember'));
        return redirect()->intended('/control-style');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/control-style/login');
    }

    public function showPasskeyVerify()
    {
        $userId = session()->get('pending_auth_user_id');
        if (!$userId) {
            return redirect()->route('control-style.login');
        }

        $user = User::find($userId);
        if (!$user) {
            session()->forget('pending_auth_user_id');
            return redirect()->route('control-style.login');
        }

        return view('admin.passkey-verify', compact('user'));
    }

    public function passkeyOptions(Request $request)
    {
        $userId = session()->get('pending_auth_user_id');
        if (!$userId) {
            return response()->json(['error' => 'انتهت الجلسة'], 400);
        }

        $user = User::find($userId);
        if (!$user || $user->passkeys->isEmpty()) {
            return response()->json(['error' => 'لا توجد مفاتيح مرور لهذا الحساب'], 404);
        }

        $allowedCredentials = $user->passkeys->map(function ($passkey) {
            return [
                'type' => 'public-key',
                'id' => $passkey->credential_id,
            ];
        })->toArray();

        $challenge = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');

        $options = [
            'challenge' => $challenge,
            'allowCredentials' => $allowedCredentials,
            'timeout' => 60000,
            'userVerification' => 'preferred',
        ];

        session()->put('webauthn_auth_challenge', $challenge);

        return response()->json($options);
    }

    public function passkeyAuthenticate(Request $request)
    {
        $request->validate(['credential' => 'required|array']);

        $userId = session()->get('pending_auth_user_id');
        $challenge = session()->get('webauthn_auth_challenge');

        if (!$userId || !$challenge) {
            return response()->json(['error' => 'انتهت الجلسة'], 400);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'المستخدم غير موجود'], 404);
        }

        $credential = $request->input('credential');
        $passkey = Passkey::where('credential_id', $credential['id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$passkey) {
            return response()->json(['error' => 'مفتاح المرور غير معروف'], 400);
        }

        $passkey->update([
            'counter' => $passkey->counter + 1,
            'last_used_at' => now(),
        ]);

        Auth::login($user);

        session()->forget(['webauthn_auth_challenge', 'pending_auth_user_id']);

        return response()->json(['success' => true, 'redirect' => '/control-style']);
    }
}
