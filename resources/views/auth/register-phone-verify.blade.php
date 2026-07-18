@extends('layouts.frontend')

@section('title', 'تأكيد رقم الهاتف - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/categories/dresses.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- OTP Verification Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-shield-alt text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">تأكيد رقم الهاتف</h2>
            <p class="text-gray-500">أدخلي رمز التحقق المرسل إلى هاتفك</p>
            <p class="text-primary-600 font-semibold mt-2">{{ $phone }}</p>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.phone.verify.submit') }}">
            @csrf
            <input type="hidden" name="phone" value="{{ $phone }}">

            <!-- OTP Code -->
            <div class="mb-6">
                <label for="otp" class="block font-semibold mb-2 text-gray-700">رمز التحقق</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-key"></i>
                    </span>
                    <input id="otp" type="text" name="otp" required autofocus maxlength="6" pattern="[0-9]{6}" class="input-field pr-12 font-sans text-center text-2xl tracking-widest" placeholder="000000" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('otp')" class="mt-2 text-red-500 text-sm" />
                <p class="text-gray-500 text-sm mt-2">رمز مكون من 6 أرقام - صالح لمدة 10 دقائق</p>
            </div>

            <div>
                <button type="submit" class="btn-primary w-full text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>تأكيد الرمز</span>
                    <i class="fas fa-check"></i>
                </button>
            </div>

            <div class="mt-6 text-center">
                <form method="POST" action="{{ route('register.phone.resend') }}">
                    @csrf
                    <input type="hidden" name="phone" value="{{ $phone }}">
                    <button type="submit" class="text-primary-500 hover:text-primary-600 font-semibold transition">
                        لم يصلك الرمز؟ <span class="underline">إعادة الإرسال</span>
                    </button>
                </form>
            </div>
            
            <div class="mt-4 text-center">
                <a href="{{ route('register.phone') }}" class="text-gray-600 hover:text-primary-600 font-semibold transition">
                    <i class="fas fa-arrow-right ml-2"></i>تعديل رقم الهاتف
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
