@extends('layouts.frontend')

@section('title', 'تم استلام طلبك بنجاح')
@section('description', 'تم استلام طلبك من شي إن بنجاح')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 to-pink-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Success Header -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-8 text-center text-white">
                <div class="mb-4">
                    <div class="inline-block bg-white rounded-full p-4">
                        <i class="fas fa-check-circle text-6xl text-green-500"></i>
                    </div>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">
                    تم استلام طلبك بنجاح!
                </h1>
                <p class="text-lg opacity-90">
                    شكراً لثقتك بنا
                </p>
            </div>

            <!-- Success Content -->
            <div class="p-8">
                <div class="text-center mb-8">
                    <div class="inline-block bg-purple-100 rounded-full p-4 mb-4">
                        <i class="fas fa-box-open text-4xl text-purple-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-3">
                        ماذا يحدث الآن؟
                    </h2>
                    <p class="text-gray-600 text-lg">
                        سنتواصل معك خلال <span class="font-bold text-purple-600">24 ساعة</span> لتأكيد الطلب
                    </p>
                </div>

                <!-- Steps -->
                <div class="space-y-4 mb-8">
                    <div class="flex items-start gap-4 p-4 bg-purple-50 rounded-lg">
                        <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0 font-bold">
                            1
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">مراجعة الطلب</h3>
                            <p class="text-gray-600 text-sm">سنقوم بمراجعة طلبك والتحقق من توفر المنتجات</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-lg">
                        <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0 font-bold">
                            2
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">التواصل معك</h3>
                            <p class="text-gray-600 text-sm">سنتواصل معك لتأكيد الطلب وإخبارك بالتكلفة الإجمالية شاملة الشحن</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-green-50 rounded-lg">
                        <div class="bg-green-600 text-white rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0 font-bold">
                            3
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">الطلب والشحن</h3>
                            <p class="text-gray-600 text-sm">بعد تأكيد الطلب، سنقوم بطلبه من شي إن وشحنه إليك</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-yellow-50 rounded-lg">
                        <div class="bg-yellow-600 text-white rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0 font-bold">
                            4
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 mb-1">استلام الطلب</h3>
                            <p class="text-gray-600 text-sm">سيتم توصيل طلبك إلى عنوانك خلال 10-20 يوم عمل</p>
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-blue-50 border-r-4 border-blue-400 p-6 rounded-lg mb-8">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-info-circle text-blue-600 text-2xl mt-1"></i>
                        <div>
                            <h3 class="font-bold text-blue-900 mb-2">معلومات مهمة</h3>
                            <ul class="space-y-2 text-blue-800 text-sm">
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle text-blue-600 mt-1"></i>
                                    <span>تأكد من أن رقم هاتفك صحيح حتى نتمكن من التواصل معك</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle text-blue-600 mt-1"></i>
                                    <span>سيتم احتساب تكلفة الشحن والجمارك حسب الوزن والحجم</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle text-blue-600 mt-1"></i>
                                    <span>يمكنك إلغاء أو تعديل الطلب قبل التأكيد النهائي</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a 
                        href="{{ route('shein.browse') }}"
                        class="block text-center bg-gradient-to-r from-purple-600 to-pink-600 text-white py-4 rounded-lg font-bold hover:from-purple-700 hover:to-pink-700 transition-all"
                    >
                        <i class="fas fa-shopping-bag mr-2"></i>
                        تصفح المزيد من المنتجات
                    </a>

                    <a 
                        href="{{ route('home') }}"
                        class="block text-center border-2 border-purple-600 text-purple-600 py-4 rounded-lg font-bold hover:bg-purple-50 transition-colors"
                    >
                        <i class="fas fa-home mr-2"></i>
                        العودة للرئيسية
                    </a>
                </div>

                <!-- Contact Info -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600 mb-2">هل لديك أي استفسار؟</p>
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

        <!-- Animated Confetti Effect -->
        <div class="text-center mt-8">
            <div class="animate-bounce">
                <i class="fas fa-gift text-4xl text-purple-600"></i>
            </div>
            <p class="text-gray-600 mt-2 font-semibold">
                نتمنى لك تجربة تسوق رائعة!
            </p>
        </div>
    </div>
</div>

<style>
@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

.animate-bounce {
    animation: bounce 2s infinite;
}
</style>

@endsection
