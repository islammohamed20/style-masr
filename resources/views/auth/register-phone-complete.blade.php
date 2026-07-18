@extends('layouts.frontend')

@section('title', 'إكمال التسجيل - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/categories/dresses.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Complete Registration Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-600 shadow-inner">
                <i class="fas fa-check-circle text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">إكمال التسجيل</h2>
            <p class="text-gray-500">أكملي بياناتك لإنشاء الحساب</p>
        </div>

        <form method="POST" action="{{ route('register.phone.complete') }}">
            @csrf

            <!-- Phone (Read-only) -->
            <div class="mb-4">
                <label for="phone" class="block font-semibold mb-2 text-gray-700">رقم الهاتف</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input id="phone" type="tel" value="{{ $phone }}" readonly class="input-field pr-12 font-sans text-left bg-gray-100" dir="ltr">
                </div>
                <p class="text-green-600 text-sm mt-1"><i class="fas fa-check-circle ml-1"></i>تم تأكيد رقم الهاتف</p>
            </div>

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

            <!-- Email -->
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
                
                <!-- Password Strength Indicator -->
                <div class="mt-2">
                    <div class="flex gap-1 mb-1">
                        <div id="strength-1" class="h-1 flex-1 bg-gray-200 rounded"></div>
                        <div id="strength-2" class="h-1 flex-1 bg-gray-200 rounded"></div>
                        <div id="strength-3" class="h-1 flex-1 bg-gray-200 rounded"></div>
                        <div id="strength-4" class="h-1 flex-1 bg-gray-200 rounded"></div>
                    </div>
                    <p id="strength-text" class="text-sm text-gray-500">قوة كلمة المرور: <span class="font-semibold">ضعيفة</span></p>
                </div>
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
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const strengthBars = [
        document.getElementById('strength-1'),
        document.getElementById('strength-2'),
        document.getElementById('strength-3'),
        document.getElementById('strength-4')
    ];
    const strengthText = document.getElementById('strength-text');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        // Check password strength
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/[0-9]/)) strength++;
        if (password.match(/[^a-zA-Z0-9]/)) strength++;

        // Update strength bars
        const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
        const texts = ['ضعيفة', 'متوسطة', 'قوية', 'قوية جداً'];
        const textColors = ['text-red-500', 'text-orange-500', 'text-yellow-500', 'text-green-500'];

        strengthBars.forEach((bar, index) => {
            bar.className = 'h-1 flex-1 rounded ' + (index < strength ? colors[strength - 1] : 'bg-gray-200');
        });

        if (password.length === 0) {
            strengthText.innerHTML = 'قوة كلمة المرور: <span class="font-semibold">ضعيفة</span>';
            strengthText.className = 'text-sm text-gray-500';
        } else {
            strengthText.innerHTML = 'قوة كلمة المرور: <span class="font-semibold ' + textColors[strength - 1] + '">' + texts[strength - 1] + '</span>';
        }
    });
});
</script>
@endsection
