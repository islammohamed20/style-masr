@extends('layouts.frontend')

@section('title', 'تفضيلات الإشعارات - Style Masr')

@section('content')
<div class="relative min-h-[80vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/categories/dresses.png') }}" alt="Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Preferences Card -->
    <div class="card w-full max-w-lg p-8 md:p-10 relative z-10 shadow-2xl bg-white/95 backdrop-blur-sm border border-white/20">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4 text-primary-600 shadow-inner">
                <i class="fas fa-bell text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold mb-2 text-gray-800">تفضيلات الإشعارات</h2>
            <p class="text-gray-500">كيف تفضلين استقبال إشعارات طلباتك والعروض الخاصة؟</p>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('notification.preferences.store') }}">
            @csrf

            <div class="space-y-4 mb-8">
                <!-- Email Option -->
                <label class="flex items-center gap-4 p-5 border-2 rounded-xl cursor-pointer transition hover:border-primary-300 {{ old('notify_email', $user->notify_email) ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}">
                    <input type="checkbox" name="notify_email" value="1" {{ old('notify_email', $user->notify_email) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 cursor-pointer">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-500">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">البريد الإلكتروني</p>
                            <p class="text-sm text-gray-500">استقبال الإشعارات والعروض عبر الإيميل</p>
                        </div>
                    </div>
                </label>

                <!-- WhatsApp Option -->
                <label class="flex items-center gap-4 p-5 border-2 rounded-xl cursor-pointer transition hover:border-primary-300 {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'border-primary-500 bg-primary-50' : 'border-gray-200' }}">
                    <input type="checkbox" name="notify_whatsapp" value="1" {{ old('notify_whatsapp', $user->notify_whatsapp) ? 'checked' : '' }} class="w-6 h-6 rounded border-gray-300 text-primary-500 shadow-sm focus:ring-primary-400 cursor-pointer">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-500">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800">واتساب</p>
                            <p class="text-sm text-gray-500">استقبال الإشعارات والعروض عبر واتساب</p>
                        </div>
                    </div>
                </label>
            </div>

            <!-- Info Box -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                    <p class="text-sm text-blue-700">
                        يمكنك اختيار طريقة واحدة أو كلتا الطريقتين. ويمكنك تغيير هذه التفضيلات لاحقاً من إعدادات حسابك.
                    </p>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1 text-lg py-3 flex justify-center items-center gap-3 shadow-lg hover:-translate-y-0.5">
                    <span>حفظ التفضيلات</span>
                    <i class="fas fa-check"></i>
                </button>

                <form method="POST" action="{{ route('notification.preferences.skip') }}" class="inline">
                    @csrf
                    <button type="submit" class="btn-outline px-6 py-3 text-lg font-semibold">
                        تخطي
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
