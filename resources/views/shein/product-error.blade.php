@extends('layouts.frontend')

@section('title', 'خطأ في تحميل المنتج')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Error Icon -->
            <div class="bg-gradient-to-r from-red-500 to-pink-500 p-8 text-center text-white">
                <div class="mb-4">
                    <div class="inline-block bg-white rounded-full p-4">
                        <i class="fas fa-exclamation-triangle text-6xl text-red-500"></i>
                    </div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">
                    عذراً، حدث خطأ
                </h1>
                <p class="text-lg opacity-90">
                    لم نتمكن من تحميل المنتج
                </p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <div class="text-center mb-8">
                    <p class="text-gray-700 text-lg mb-4">
                        المنتج رقم: <code class="bg-gray-100 px-3 py-1 rounded">{{ $itemId }}</code>
                    </p>
                </div>

                <div class="bg-red-50 border-r-4 border-red-400 p-6 rounded-lg mb-8">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-red-600 text-2xl mt-1"></i>
                        <div>
                            <h3 class="font-bold text-red-900 mb-2">ماذا حدث؟</h3>
                            <p class="text-red-800 text-sm mb-2">
                                حدث خطأ تقني أثناء محاولة تحميل تفاصيل هذا المنتج.
                            </p>
                            <p class="text-red-700 text-sm">
                                يرجى المحاولة مرة أخرى بعد قليل.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Suggestions -->
                <div class="space-y-3 mb-8">
                    <h3 class="font-bold text-gray-800 mb-3">حاول:</h3>
                    
                    <div class="flex items-start gap-3 p-4 bg-blue-50 rounded-lg">
                        <i class="fas fa-redo text-blue-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">إعادة المحاولة</h4>
                            <p class="text-gray-600 text-sm">قد تكون مشكلة مؤقتة</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-green-50 rounded-lg">
                        <i class="fas fa-wifi text-green-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">تحقق من الاتصال</h4>
                            <p class="text-gray-600 text-sm">تأكد من اتصالك بالإنترنت</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 bg-purple-50 rounded-lg">
                        <i class="fas fa-search text-purple-600 text-xl mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-1">ابحث عن منتج آخر</h4>
                            <p class="text-gray-600 text-sm">تصفح منتجات مشابهة</p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button 
                        onclick="location.reload()"
                        class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white py-4 rounded-lg font-bold hover:from-blue-700 hover:to-cyan-700 transition-all"
                    >
                        <i class="fas fa-redo mr-2"></i>
                        إعادة المحاولة
                    </button>

                    <a 
                        href="{{ route('shein.browse') }}"
                        class="block text-center bg-gradient-to-r from-purple-600 to-pink-600 text-white py-4 rounded-lg font-bold hover:from-purple-700 hover:to-pink-700 transition-all"
                    >
                        <i class="fas fa-shopping-bag mr-2"></i>
                        تصفح المنتجات
                    </a>
                </div>

                <div class="text-center mt-6">
                    <a 
                        href="{{ route('home') }}"
                        class="text-purple-600 hover:text-purple-700 font-semibold"
                    >
                        <i class="fas fa-arrow-right mr-2"></i>
                        العودة للرئيسية
                    </a>
                </div>

                <!-- Help Section -->
                <div class="mt-8 pt-8 border-t text-center">
                    <p class="text-gray-600 mb-3">المشكلة مستمرة؟</p>
                    <div class="flex justify-center gap-4">
                        <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '')) }}" 
                           target="_blank"
                           class="text-green-600 hover:text-green-700 font-semibold">
                            <i class="fab fa-whatsapp text-xl mr-1"></i>
                            تواصل معنا عبر واتساب
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
