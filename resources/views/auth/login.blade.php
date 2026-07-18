@extends('layouts.frontend')

@section('title', 'تسجيل الدخول - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/banners/hero_banner.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Login Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-user-circle text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">تسجيل الدخول</h2>
            <p class="text-gray-500">مرحباً بك مجدداً في Style Masr</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Login Method Tabs -->
        <div class="flex gap-2 mb-6 bg-gray-100 p-1 rounded-lg">
            <button type="button" onclick="showEmailLogin()" id="email-tab" class="flex-1 py-2 px-4 rounded-md text-sm font-semibold transition bg-white text-primary-600 shadow-sm">
                <i class="fas fa-envelope ml-2"></i>البريد الإلكتروني
            </button>
            <button type="button" onclick="showPhoneLogin()" id="phone-tab" class="flex-1 py-2 px-4 rounded-md text-sm font-semibold transition text-gray-600 hover:text-primary-600">
                <i class="fas fa-mobile-alt ml-2"></i>رقم الهاتف
            </button>
        </div>

        <!-- Email Login Form -->
        <form id="email-form" method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-5">
                <label for="email" class="block font-semibold mb-2 text-gray-700">البريد الإلكتروني</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input-field pl-12 font-sans text-left" placeholder="example@email.com" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label for="password" class="block font-semibold mb-2 text-gray-700">كلمة المرور</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input id="password" type="password" name="password" required class="input-field pl-12 font-sans text-left" placeholder="••••••••" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-8">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 w-4 h-4 cursor-pointer" name="remember">
                    <span class="mr-2 text-sm text-gray-600 font-medium group-hover:text-primary-600 transition">تذكرني</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-primary-500 hover:text-primary-600 font-semibold transition" href="{{ route('password.request') }}">
                        نسيت كلمة المرور؟
                    </a>
                @endif
            </div>

            <div>
                <button type="submit" class="btn-primary w-full text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>تسجيل الدخول</span>
                    <i class="fas fa-sign-in-alt"></i>
                </button>
            </div>
        </form>

        <!-- Phone Login Form -->
        <form id="phone-form" method="POST" action="{{ route('login.phone.send') }}" class="hidden">
            @csrf

            <!-- Phone -->
            <div class="mb-5">
                <label for="phone" class="block font-semibold mb-2 text-gray-700">رقم الهاتف</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="input-field pr-12 font-sans text-left" placeholder="01xxxxxxxxx" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label for="phone_password" class="block font-semibold mb-2 text-gray-700">كلمة المرور</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input id="phone_password" type="password" name="password" class="input-field pl-12 font-sans text-left" placeholder="••••••••" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mb-8">
                <label for="phone_remember" class="inline-flex items-center cursor-pointer group">
                    <input id="phone_remember" type="checkbox" class="rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 w-4 h-4 cursor-pointer" name="remember">
                    <span class="mr-2 text-sm text-gray-600 font-medium group-hover:text-primary-600 transition">تذكرني</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-primary-500 hover:text-primary-600 font-semibold transition" href="{{ route('password.request') }}">
                        نسيت كلمة المرور؟
                    </a>
                @endif
            </div>

            <!-- Security Notice -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start gap-3">
                    <i class="fas fa-shield-alt text-blue-500 mt-1"></i>
                    <p class="text-sm text-blue-700">
                        سنرسل لك رمز تحقق إلى هاتفك للتأكد من هويتك وحماية حسابك.
                    </p>
                </div>
            </div>

            <div>
                <button type="submit" class="btn-primary w-full text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>إرسال رمز التحقق</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
        
        <div class="mt-8 text-center border-t border-gray-100 pt-6">
            <p class="text-gray-600">
                ليس لديكِ حساب؟ 
                <a href="{{ route('register.selection') }}" class="text-primary-500 hover:text-primary-600 font-bold mx-1 transition">إنشاء حساب جديد</a>
            </p>
        </div>
    </div>
</div>

<script>
function showEmailLogin() {
    document.getElementById('email-form').classList.remove('hidden');
    document.getElementById('phone-form').classList.add('hidden');
    document.getElementById('email-tab').classList.add('bg-white', 'text-primary-600', 'shadow-sm');
    document.getElementById('email-tab').classList.remove('text-gray-600');
    document.getElementById('phone-tab').classList.remove('bg-white', 'text-primary-600', 'shadow-sm');
    document.getElementById('phone-tab').classList.add('text-gray-600');
}

function showPhoneLogin() {
    document.getElementById('phone-form').classList.remove('hidden');
    document.getElementById('email-form').classList.add('hidden');
    document.getElementById('phone-tab').classList.add('bg-white', 'text-primary-600', 'shadow-sm');
    document.getElementById('phone-tab').classList.remove('text-gray-600');
    document.getElementById('email-tab').classList.remove('bg-white', 'text-primary-600', 'shadow-sm');
    document.getElementById('email-tab').classList.add('text-gray-600');
}
</script>
@endsection
