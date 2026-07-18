<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Passkey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PasskeyController extends Controller
{
    public function index()
    {
        $passkeys = Auth::user()->passkeys()->latest()->get();
        return view('admin.passkeys.index', compact('passkeys'));
    }

    public function createOptions(Request $request)
    {
        $user = Auth::user();

        $existingCredentials = $user->passkeys->map(function ($passkey) {
            return [
                'type' => 'public-key',
                'id' => $passkey->credential_id,
            ];
        })->toArray();

        $challenge = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');

        $options = [
            'challenge' => $challenge,
            'rp' => [
                'name' => config('webauthn.name', 'Style Masr Admin'),
                'id' => parse_url(config('app.url'), PHP_URL_HOST) ?? request()->getHost(),
            ],
            'user' => [
                'id' => rtrim(strtr(base64_encode((string) $user->id), '+/', '-_'), '='),
                'name' => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7],
                ['type' => 'public-key', 'alg' => -257],
            ],
            'authenticatorSelection' => [
                'authenticatorAttachment' => 'platform',
                'requireResidentKey' => true,
                'userVerification' => 'preferred',
            ],
            'excludeCredentials' => $existingCredentials,
            'attestation' => 'none',
            'timeout' => 60000,
        ];

        session()->put('webauthn_challenge', $challenge);

        return response()->json($options);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credential' => 'required|array',
        ]);

        $challenge = session()->get('webauthn_challenge');
        if (!$challenge) {
            return response()->json(['error' => 'Session expired'], 400);
        }

        $credential = $request->input('credential');

        Passkey::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'credential_id' => $credential['id'],
            'public_key' => json_encode($credential['response'] ?? []),
            'attestation_type' => 'none',
            'trust_path' => json_encode([]),
            'aaguid' => null,
            'user_handle' => rtrim(strtr(base64_encode((string) Auth::id()), '+/', '-_'), '='),
            'counter' => 0,
        ]);

        session()->forget('webauthn_challenge');

        return response()->json(['success' => true, 'message' => 'تم إضافة مفتاح المرور بنجاح']);
    }

    public function destroy(Passkey $passkey)
    {
        if ($passkey->user_id !== Auth::id()) {
            abort(403);
        }

        $passkey->delete();

        return response()->json(['success' => true, 'message' => 'تم حذف مفتاح المرور']);
    }

    public function challenge()
    {
        $user = Auth::user();
        if ($user->passkeys->isEmpty()) {
            return redirect()->route('control-style.passkeys.index');
        }

        return view('admin.passkeys.challenge');
    }

    public function options()
    {
        $user = Auth::user();
        if ($user->passkeys->isEmpty()) {
            return response()->json(['error' => 'لا توجد مفاتيح مرور مسجلة'], 404);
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

    public function verify(Request $request)
    {
        $user = Auth::user();
        $data = $request->only(['id', 'rawId', 'response', 'type']);

        $challenge = session()->get('webauthn_auth_challenge');
        if (!$challenge) {
            return response()->json(['error' => 'انتهت الجلسة'], 400);
        }

        $passkey = Passkey::where('credential_id', $data['id'])
            ->where('user_id', $user->id)
            ->first();

        if (!$passkey) {
            return response()->json(['error' => 'مفتاح المرور غير معروف'], 400);
        }

        // Update counter and last used
        $passkey->update([
            'counter' => $passkey->counter + 1,
            'last_used_at' => now(),
        ]);

        // Mark session as verified
        $request->session()->put('admin.passkey_verified', true);
        $user->forceFill([
            'admin_session_id' => $request->session()->getId(),
        ])->save();

        session()->forget('webauthn_auth_challenge');

        return response()->json([
            'redirect' => route('control-style.dashboard'),
        ]);
    }
}
