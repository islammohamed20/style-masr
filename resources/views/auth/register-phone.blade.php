@extends('layouts.frontend')

@section('title', 'التسجيل برقم الهاتف - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/categories/dresses.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Phone Form Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-mobile-alt text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">التسجيل برقم الهاتف</h2>
            <p class="text-gray-500">أدخلي رقم هاتفك لتلقي رمز التحقق</p>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.phone.send') }}">
            @csrf

            <!-- Phone -->
            <div class="mb-6">
                <label for="phone" class="block font-semibold mb-2 text-gray-700">رقم الهاتف</label>
                <div class="relative">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autofocus class="input-field pr-12 font-sans text-left" placeholder="01xxxxxxxxx" dir="ltr">
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-red-500 text-sm" />
                <p class="text-gray-500 text-sm mt-2">سيتم إرسال رمز تحقق مكون من 6 أرقام إلى هاتفك</p>
            </div>

            <div>
                <button type="submit" class="btn-primary w-full text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>إرسال رمز التحقق</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            
            <div class="mt-6 text-center">
                <a href="{{ route('register.selection') }}" class="text-gray-600 hover:text-primary-600 font-semibold transition">
                    <i class="fas fa-arrow-right ml-2"></i>عودة لاختيار طريقة التسجيل
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
