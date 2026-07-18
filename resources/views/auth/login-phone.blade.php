@extends('layouts.frontend')

@section('title', 'تسجيل الدخول برقم الهاتف - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/banners/hero_banner.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Phone Login Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-mobile-alt text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">تسجيل الدخول برقم الهاتف</h2>
            <p class="text-gray-500">أدخلي رقم هاتفك وكلمة المرور</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.phone.send') }}">
            @csrf

            <!-- Phone -->
            <div class="mb-5">
                <label for="phone" class="block font-semibold mb-2 text-gray-700">رقم الهاتف</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autofocus class="input-field pr-12 font-sans text-left" placeholder="01xxxxxxxxx" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-500 text-sm" />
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
                    <span>إرسال رمز التحقق</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>

            <!-- Security Notice -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start gap-3">
                    <i class="fas fa-shield-alt text-blue-500 mt-1"></i>
                    <p class="text-sm text-blue-700">
                        سنرسل لك رمز تحقق إلى هاتفك للتأكد من هويتك وحماية حسابك.
                    </p>
                </div>
            </div>
            
            <div class="mt-6 text-center">
                <a href="{{ route('login.selection') }}" class="text-gray-600 hover:text-primary-600 font-semibold transition">
                    <i class="fas fa-arrow-right ml-2"></i>عودة لاختيار طريقة تسجيل الدخول
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
