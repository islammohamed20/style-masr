@extends('layouts.frontend')

@section('title', 'إنشاء حساب جديد - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/categories/dresses.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Register Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-user-plus text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">إنشاء حساب</h2>
            <p class="text-gray-500">انضمي لمجتمعنا الأنيق</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-4">
                <label for="name" class="block font-semibold mb-2 text-gray-700">الاسم الكامل</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="input-field pr-12 font-sans" placeholder="مثال: سارة أحمد">
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block font-semibold mb-2 text-gray-700">البريد الإلكتروني</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input-field pl-12 font-sans text-left" placeholder="example@email.com" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Phone -->
            <div class="mb-4">
                <label for="phone" class="block font-semibold mb-2 text-gray-700">رقم الهاتف</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="input-field pr-12 font-sans text-left" placeholder="01xxxxxxxxx" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-500 text-sm" />
                <p class="text-gray-500 text-sm mt-1">اختياري - للإشعارات والتأكيد</p>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block font-semibold mb-2 text-gray-700">كلمة المرور</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input id="password" type="password" name="password" required class="input-field pl-12 font-sans text-left" placeholder="••••••••" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-8">
                <label for="password_confirmation" class="block font-semibold mb-2 text-gray-700">تأكيد كلمة المرور</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="input-field pl-12 font-sans text-left" placeholder="••••••••" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm" />
            </div>

            <div>
                <button type="submit" class="btn-primary w-full text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>إنشاء حساب</span>
                    <i class="fas fa-user-check"></i>
                </button>
            </div>
            
            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <p class="text-gray-600">
                    لديكِ حساب بالفعل؟ 
                    <a href="{{ route('login') }}" class="text-primary-500 hover:text-primary-600 font-bold mx-1 transition">تسجيل الدخول</a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
