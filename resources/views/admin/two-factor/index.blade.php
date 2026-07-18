@extends('layouts.admin')

@section('title', 'التحقق الثنائي')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">إعداد التحقق الثنائي (2FA)</h3>
    </div>
    <div class="admin-card-body">

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle text-green-500"></i>
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
        @endif

        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-center gap-3">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            <p class="text-sm text-red-700">{{ $errors->first() }}</p>
        </div>
        @endif

        @if($user->two_factor_enabled)
        {{-- 2FA is enabled --}}
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-green-800 text-lg">التحقق الثنائي مفعّل</h4>
                    <p class="text-sm text-green-600">حسابك محمي. سيُطلب منك رمز التحقق عند كل تسجيل دخول.</p>
                </div>
            </div>
        </div>

        <div class="border border-red-200 rounded-xl p-6">
            <h4 class="font-bold text-gray-800 mb-3">إلغاء تفعيل التحقق الثنائي</h4>
            <p class="text-sm text-gray-500 mb-4">لإلغاء التفعيل، أدخل الرمز الحالي من تطبيق المصادقة للتأكيد.</p>
            <form method="POST" action="{{ route('control-style.2fa.disable') }}" class="flex gap-3">
                @csrf
                <input type="text"
                       name="code"
                       required
                       maxlength="6"
                       inputmode="numeric"
                       placeholder="أدخل رمز التحقق"
                       class="flex-1 border-2 border-gray-300 rounded-xl px-4 py-3 focus:border-red-400 focus:outline-none text-center font-bold tracking-widest">
                <button type="submit"
                        class="bg-red-500 text-white font-bold px-6 py-3 rounded-xl hover:bg-red-600 transition-colors">
                    إلغاء التفعيل
                </button>
            </form>
        </div>

        @else
        {{-- 2FA is disabled --}}
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-yellow-800 text-lg">التحقق الثنائي غير مفعّل</h4>
                    <p class="text-sm text-yellow-600">فعّل التحقق الثنائي لتأمين حسابك بشكل أفضل.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- QR Code --}}
            <div class="border border-gray-200 rounded-xl p-6 text-center">
                <h4 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-qrcode text-[#C9A84C] ml-2"></i>
                    امسح رمز QR
                </h4>
                <p class="text-sm text-gray-500 mb-4">افتح تطبيق <strong>Google Authenticator</strong> أو <strong>Authy</strong> وامسح هذا الرمز</p>
                @if($qrCode)
                <div class="flex justify-center mb-4">
                    <div class="p-3 bg-white border-2 border-gray-200 rounded-xl inline-block">
                        <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code" class="w-40 h-40">
                    </div>
                </div>
                @endif
                <p class="text-xs text-gray-400">أو أدخل المفتاح يدوياً:</p>
                <code class="block bg-gray-100 rounded-lg px-3 py-2 text-sm font-mono mt-2 break-all">{{ $secret }}</code>
            </div>

            {{-- Verification Form --}}
            <div class="border border-gray-200 rounded-xl p-6">
                <h4 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-check-circle text-[#C9A84C] ml-2"></i>
                    أدخل رمز التحقق
                </h4>
                <p class="text-sm text-gray-500 mb-4">بعد مسح الرمز، أدخل الرمز المكوّن من 6 أرقام من التطبيق</p>
                <form method="POST" action="{{ route('control-style.2fa.enable') }}" class="space-y-4">
                    @csrf
                    <input type="text"
                           name="code"
                           required
                           maxlength="6"
                           inputmode="numeric"
                           placeholder="000000"
                           autofocus
                           class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 focus:border-[#C9A84C] focus:outline-none text-center font-bold text-2xl tracking-widest">
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-[#C9A84C] to-[#8B7355] text-white font-bold py-3 rounded-xl hover:opacity-90 transition-opacity">
                        <i class="fas fa-shield-alt ml-2"></i>
                        تفعيل التحقق الثنائي
                    </button>
                </form>

                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-xs text-blue-700">
                        <i class="fas fa-info-circle ml-1"></i>
                        <strong>تطبيقات المصادقة المدعومة:</strong><br>
                        Google Authenticator, Authy, Microsoft Authenticator
                    </p>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
