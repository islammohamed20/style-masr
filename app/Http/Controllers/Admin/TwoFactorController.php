<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function index()
    {
        $user = Auth::user();
        $qrCode = null;
        $secret = null;

        if (!$user->two_factor_enabled) {
            $secret = $this->google2fa->generateSecretKey();
            session()->put('2fa_setup_secret', $secret);

            $otpauthUrl = $this->google2fa->getQRCodeUrl(
                config('app.name', 'Style Masr Admin'),
                $user->email,
                $secret
            );

            $renderer = new ImageRenderer(
                new RendererStyle(200),
                new SvgImageBackEnd()
            );
            $writer = new Writer($renderer);
            $qrCode = base64_encode($writer->writeString($otpauthUrl));
        }

        return view('admin.two-factor.index', compact('user', 'qrCode', 'secret'));
    }

    public function enable(Request $request)
    {
        $request->validate(['code' => 'required|string|digits:6']);

        $user = Auth::user();
        $secret = session()->get('2fa_setup_secret');

        if (!$secret) {
            return back()->withErrors(['code' => 'انتهت صلاحية الجلسة، حاول مجدداً']);
        }

        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'الرمز غير صحيح، تأكد من الرمز في تطبيق المصادقة']);
        }

        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
        ]);

        session()->forget('2fa_setup_secret');

        return back()->with('success', 'تم تفعيل التحقق الثنائي بنجاح');
    }

    public function disable(Request $request)
    {
        $request->validate(['code' => 'required|string|digits:6']);

        $user = Auth::user();

        if (!$user->two_factor_enabled || !$user->two_factor_secret) {
            return back()->withErrors(['code' => 'التحقق الثنائي غير مفعل']);
        }

        $valid = $this->google2fa->verifyKey($user->two_factor_secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'الرمز غير صحيح']);
        }

        $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ]);

        return back()->with('success', 'تم إلغاء تفعيل التحقق الثنائي');
    }

    public function showVerify()
    {
        if (!session()->has('pending_auth_user_id')) {
            return redirect()->route('control-style.login');
        }

        return view('admin.two-factor.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string|digits:6']);

        $userId = session()->get('pending_auth_user_id');
        if (!$userId) {
            return redirect()->route('control-style.login');
        }

        $user = \App\Models\User::find($userId);
        if (!$user) {
            return redirect()->route('control-style.login');
        }

        $valid = $this->google2fa->verifyKey($user->two_factor_secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'الرمز غير صحيح، تأكد من التطبيق']);
        }

        Auth::login($user);
        session()->forget('pending_auth_user_id');

        return redirect()->intended('/control-style');
    }
}
