@extends('layouts.frontend')

@section('title', 'اختر طريقة تسجيل الدخول - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-ivory"></div>
    </div>

    <!-- Selection Card -->
    <div class="card w-full max-w-md p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-ivory-200 rounded-full flex items-center justify-center mx-auto mb-4 text-ink shadow-inner">
                <i class="fas fa-user-circle text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">تسجيل الدخول</h2>
            <p class="text-gray-500">اختر طريقة تسجيل الدخول المناسبة لك</p>
        </div>

        <div class="space-y-4">
            <!-- Email Login -->
            <a href="{{ route('login') }}" class="block w-full">
                <div class="border-2 border-gray-200 rounded-sm p-6 hover:border-ink hover:bg-ivory transition-all cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-ivory-200 rounded-full flex items-center justify-center text-ink group-hover:bg-ink group-hover:text-paper transition">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="font-bold text-gray-800 text-lg">البريد الإلكتروني</h3>
                            <p class="text-gray-500 text-sm">تسجيل الدخول باستخدام البريد الإلكتروني</p>
                        </div>
                    </div>
                </div>
            </a>

            <!-- Phone Login -->
            <a href="{{ route('login.phone') }}" class="block w-full">
                <div class="border-2 border-gray-200 rounded-sm p-6 hover:border-ink hover:bg-ivory transition-all cursor-pointer group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-ivory-200 rounded-full flex items-center justify-center text-ink group-hover:bg-ink group-hover:text-paper transition">
                            <i class="fas fa-mobile-alt text-xl"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="font-bold text-gray-800 text-lg">رقم الهاتف</h3>
                            <p class="text-gray-500 text-sm">تسجيل الدخول باستخدام رقم الهاتف</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="mt-8 text-center border-t border-gray-100 pt-6">
            <p class="text-gray-600">
                ليس لديكِ حساب؟ 
                <a href="{{ route('register.selection') }}" class="text-ink hover:text-ink font-bold mx-1 transition">إنشاء حساب جديد</a>
            </p>
        </div>
    </div>
</div>
@endsection
