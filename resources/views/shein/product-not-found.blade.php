@extends('layouts.frontend')

@section('title', 'المنتج غير موجود')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Error Icon -->
            <div class="bg-gradient-to-r from-orange-500 to-red-500 p-8 text-center text-white">
                <div class="mb-4">
                    <div class="inline-block bg-white rounded-full p-4">
                        <i class="fas fa-box-open text-6xl text-orange-500"></i>
                    </div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">
                    المنتج غير متوفر
                </h1>
                <p class="text-lg opacity-90">
                    عذراً، هذا المنتج غير متوفر حالياً
                </p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-gray-700 text-lg mb-4">
                        المنتج رقم: <code class="bg-gray-100 px-3 py-1 rounded">{{ $itemId }}</code>
                    </p>
                    <p class="text-gray-600">
                        قد يكون المنتج:
                    </p>
                </div>

                <div class="space-y-3 mb-8">
                    <div class="flex items-start gap-3 p-4 bg-orange-50 rounded-lg">
                        <i class="fas fa-circle-xmark text-orange-600 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">غير متوفر</h3>
                            <p class="text-gray-600 text-sm">المنتج نفذ من المخزون أو تم إيقافه</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-blue-50 rounded-lg">
                        <i class="fas fa-link-slash text-blue-600 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">رابط خاطئ</h3>
                            <p class="text-gray-600 text-sm">قد يكون هناك خطأ في رابط المنتج</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-purple-50 rounded-lg">
                        <i class="fas fa-clock text-purple-600 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">مؤقتاً</h3>
                            <p class="text-gray-600 text-sm">المنتج قد يعود للتوفر قريباً</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a 
                        href="{{ route('shein.browse') }}"
                        class="block text-center bg-gradient-to-r from-purple-600 to-pink-600 text-white py-4 rounded-lg font-bold hover:from-purple-700 hover:to-pink-700 transition-all"
                    >
                        <i class="fas fa-shopping-bag mr-2"></i>
                        تصفح منتجات أخرى
                    </a>

                    <a 
                        href="{{ route('home') }}"
                        class="block text-center border-2 border-purple-600 text-purple-600 py-4 rounded-lg font-bold hover:bg-purple-50 transition-colors"
                    >
                        <i class="fas fa-home mr-2"></i>
                        العودة للرئيسية
                    </a>
                </div>

                <!-- Help Section -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600 mb-3">تحتاج مساعدة؟</p>
                    <div class="flex justify-center gap-4">
                        <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '')) }}" 
                           target="_blank"
                           class="text-green-600 hover:text-green-700 font-semibold">
                            <i class="fab fa-whatsapp text-xl mr-1"></i>
                            واتساب
                        </a>
                        @if(\App\Models\Setting::get('contact_phone'))
                        <a href="tel:{{ \App\Models\Setting::get('contact_phone') }}" 
                           class="text-purple-600 hover:text-purple-700 font-semibold">
                            <i class="fas fa-phone text-xl mr-1"></i>
                            اتصل بنا
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
