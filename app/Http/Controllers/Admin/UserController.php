<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PragmaRX\Google2FA\Google2FA;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', true)->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $data['is_admin'] = true;
        $data['is_active'] = $request->boolean('is_active', true);

        $user = User::create($data);

        return redirect()->route('control-style.users.edit', $user)
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
            'two_factor_code' => 'nullable|string|digits:6',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = $data['password'];
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active', false);

        unset($data['two_factor_code']);

        // Require the current admin's 2FA code when changing the active state
        if ($user->is_active !== $data['is_active']) {
            $admin = auth()->user();
            if (!$admin || !$admin->two_factor_enabled || !$admin->two_factor_secret) {
                return back()->withErrors(['two_factor_code' => 'يجب تفعيل المصادقة الثنائية في حسابك أولاً لتغيير حالة مستخدم'])->withInput();
            }

            $code = $request->input('two_factor_code');
            if (!$code) {
                return back()->withErrors(['two_factor_code' => 'كود Google Authenticator مطلوب لتغيير حالة المستخدم'])->withInput();
            }

            $google2fa = new Google2FA();
            if (!$google2fa->verifyKey($admin->two_factor_secret, $code, 2)) {
                return back()->withErrors(['two_factor_code' => 'كود Google Authenticator غير صحيح'])->withInput();
            }
        }

        $user->update($data);

        return redirect()->route('control-style.users.edit', $user)
            ->with('success', 'تم تحديث المستخدم بنجاح');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'لا يمكن حذف حسابك الخاص');
        }

        $admin = auth()->user();
        if (!$admin || !$admin->two_factor_enabled || !$admin->two_factor_secret) {
            return redirect()->back()->with('error', 'يجب تفعيل المصادقة الثنائية في حسابك أولاً لحذف مستخدم');
        }

        $code = $request->input('two_factor_code');
        if (!$code) {
            return redirect()->back()->with('error', 'كود Google Authenticator مطلوب لحذف المستخدم');
        }

        $google2fa = new Google2FA();
        if (!$google2fa->verifyKey($admin->two_factor_secret, $code, 2)) {
            return redirect()->back()->with('error', 'كود Google Authenticator غير صحيح');
        }

        $user->delete();
        return redirect()->route('control-style.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }
}
