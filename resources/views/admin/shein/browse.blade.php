@extends('layouts.admin')

@section('title', 'تصفح SHEIN API')

@section('content')
<div x-data="sheinBrowser()" class="space-y-6">

    {{-- Header --}}
    <div class="relative bg-white rounded-3xl p-6 shadow-sm border border-gray-100 mb-8 overflow-hidden group">
        <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-full -mr-16 -mt-16 transition-transform duration-500 group-hover:scale-110"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-teal-50 rounded-full -ml-12 -mb-12 transition-transform duration-500 group-hover:scale-110"></div>
        
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg shadow-green-100">
                    <i class="fas fa-globe"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-gray-900 tracking-tight">تصفح SHEIN API</h1>
                    <p class="text-sm font-medium text-gray-500 mt-1">تصفح منتجات SHEIN مباشرة من السيرفرات المكتشفة من APK</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('control-style.shein.index') }}" class="flex items-center gap-2 bg-white border-2 border-gray-100 text-gray-700 py-3 px-6 rounded-2xl font-bold hover:border-purple-200 hover:text-purple-600 transition-all active:scale-95">
                    <i class="fas fa-arrow-right"></i>
                    العودة لـ Syncing Shein
                </a>
            </div>
        </div>
    </div>

    {{-- API Status --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="relative flex h-3.5 w-3.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :class="apiStatus === 'connected' ? 'bg-green-400' : apiStatus === 'error' ? 'bg-red-400' : 'bg-yellow-400'"></span>
                    <span class="relative inline-flex rounded-full h-3.5 w-3.5" :class="apiStatus === 'connected' ? 'bg-green-500' : apiStatus === 'error' ? 'bg-red-500' : 'bg-yellow-500'"></span>
                </span>
                <span class="text-sm font-bold text-gray-700" x-text="apiStatusText"></span>
            </div>
            <div class="text-xs text-gray-400 font-bold bg-gray-50 px-4 py-2 rounded-xl border border-gray-100/50">
                السيرفرات النشطة: <code class="text-purple-600 font-mono mx-1">api-service.shein.com</code> | <code class="text-purple-600 font-mono mx-1">api-shein.shein.com</code>
            </div>
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="bg-white rounded-[2.5rem] p-6 shadow-sm border border-gray-100 mb-8">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" x-model="searchKeyword" @keydown.enter="searchProducts()"
                       placeholder="ابحث عن منتج (مثال: فستان، حقيبة، حذاء)..."
                       class="w-full rounded-2xl border-2 border-gray-50 bg-gray-50 text-sm py-3.5 pr-11 pl-4 focus:bg-white focus:border-green-200 focus:ring-0 transition-all">
            </div>
            <div class="w-full md:w-56">
                <input type="text" x-model="goodsIdInput" @keydown.enter="fetchSingleProduct()"
                       placeholder="أو أدخل Goods ID..."
                       class="w-full rounded-2xl border-2 border-gray-50 bg-gray-50 text-sm py-3.5 px-4 focus:bg-white focus:border-green-200 focus:ring-0 transition-all">
            </div>
            <div class="flex gap-2">
                <button @click="searchProducts()" :disabled="isLoading"
                        class="bg-gray-900 text-white px-8 py-3.5 rounded-2xl font-black text-sm hover:bg-black hover:shadow-xl hover:shadow-gray-200 transition-all active:scale-95 disabled:opacity-50 flex items-center gap-2">
                    <i class="fas fa-search" x-show="!isLoading"></i>
                    <i class="fas fa-spinner fa-spin" x-show="isLoading"></i>
                    بحث في API
                </button>
                <button @click="fetchSingleProduct()" :disabled="isLoading || !goodsIdInput"
                        class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3.5 rounded-2xl font-black text-sm hover:shadow-xl hover:shadow-purple-100 transition-all active:scale-95 disabled:opacity-50 flex items-center gap-2">
                    <i class="fas fa-cloud-download-alt" x-show="!isLoading"></i>
                    <i class="fas fa-spinner fa-spin" x-show="isLoading"></i>
                    جلب بـ ID
                </button>
            </div>
        </div>
    </div>

    {{-- Loading State --}}
    <div x-show="isLoading" x-cloak class="flex items-center justify-center py-20">
        <div class="text-center">
            <div class="w-20 h-20 mx-auto bg-gradient-to-br from-green-50 to-teal-50 rounded-3xl flex items-center justify-center mb-4 animate-bounce">
                <i class="fas fa-spinner fa-spin text-3xl text-green-600"></i>
            </div>
            <p class="text-sm font-bold text-gray-500">جاري الاتصال بقواعد بيانات SHEIN وتحليل البيانات...</p>
        </div>
    </div>

    {{-- Raw API Response (Debug) --}}
    <div x-show="rawResponse && showDebug" x-cloak class="bg-gray-900 rounded-[2rem] p-6 shadow-2xl border border-gray-800 mb-6">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs text-green-400 font-mono font-bold flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-green-500 animate-ping"></span>
                RAW SHEIN RESPONSE
            </span>
            <button @click="showDebug = false" class="text-xs font-bold text-gray-500 hover:text-white transition-colors">إخفاء</button>
        </div>
        <pre class="text-xs text-green-300 font-mono overflow-auto max-h-60 scrollbar-none" x-text="JSON.stringify(rawResponse, null, 2)"></pre>
    </div>

    {{-- Product Detail Modal --}}
    <div x-show="selectedProduct" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-show="selectedProduct" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="absolute inset-0 bg-gray-900/60 backdrop-blur-md" @click="selectedProduct = null"></div>
        
        <div x-show="selectedProduct" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="relative bg-white rounded-[2.5rem] w-full max-w-3xl max-h-[90vh] overflow-y-auto shadow-2xl z-10 scrollbar-none">
            <template x-if="selectedProduct">
                <div>
                    {{-- Modal Header --}}
                    <div class="sticky top-0 bg-white/95 backdrop-blur-md border-b border-gray-100 p-6 flex items-center justify-between z-10">
                        <h3 class="font-black text-gray-900 text-lg line-clamp-1" x-text="selectedProduct.name || 'تفاصيل المنتج'"></h3>
                        <button @click="selectedProduct = null" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center hover:bg-gray-100 transition-colors">
                            <i class="fas fa-times text-gray-400"></i>
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="p-8 space-y-8">
                        {{-- Images Grid --}}
                        <div x-show="selectedProduct.image_urls && selectedProduct.image_urls.length">
                            <span class="text-xs font-black text-gray-400 mb-3 block mr-2 uppercase tracking-wider">معرض الصور</span>
                            <div class="grid grid-cols-4 gap-4">
                                <template x-for="(img, idx) in (selectedProduct.image_urls || []).slice(0, 8)" :key="idx">
                                    <div class="relative aspect-square rounded-2xl overflow-hidden shadow-sm border border-gray-100/50 bg-gray-50 group/img">
                                        <img :src="img" class="w-full h-full object-cover transition-transform duration-500 group-hover/img:scale-110" loading="lazy">
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Metadata Cards --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100/50">
                                <span class="text-[10px] font-bold text-gray-400 block mb-1">Goods ID</span>
                                <span class="font-black text-gray-900 text-sm font-mono" x-text="selectedProduct.goods_id"></span>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100/50">
                                <span class="text-[10px] font-bold text-gray-400 block mb-1">الفئة / التصنيف</span>
                                <span class="font-bold text-gray-800 text-sm" x-text="selectedProduct.category || '—'"></span>
                            </div>
                            <div class="bg-green-50/50 p-4 rounded-2xl border border-green-100/50">
                                <span class="text-[10px] font-bold text-green-500 block mb-1">السعر الأصلي</span>
                                <span class="font-black text-green-700 text-sm" x-text="(selectedProduct.price || '—') + ' ' + (selectedProduct.currency || '')"></span>
                            </div>
                            <div class="bg-red-50/50 p-4 rounded-2xl border border-red-100/50">
                                <span class="text-[10px] font-bold text-red-400 block mb-1">سعر الخصم</span>
                                <span class="font-black text-red-600 text-sm" x-text="(selectedProduct.sale_price || '—') + ' ' + (selectedProduct.currency || '')"></span>
                            </div>
                        </div>

                        {{-- Colors --}}
                        <div x-show="selectedProduct.colors && selectedProduct.colors.length">
                            <span class="text-xs font-black text-gray-400 mb-3 block mr-2 uppercase tracking-wider">الألوان المتاحة</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="color in (selectedProduct.colors || [])" :key="color.name">
                                    <span class="text-xs font-bold bg-gray-50 text-gray-600 px-3.5 py-2 rounded-xl border border-gray-100/50" x-text="color.name"></span>
                                </template>
                            </div>
                        </div>

                        {{-- Sizes --}}
                        <div x-show="selectedProduct.sizes && selectedProduct.sizes.length">
                            <span class="text-xs font-black text-gray-400 mb-3 block mr-2 uppercase tracking-wider">المقاسات المتاحة</span>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="size in (selectedProduct.sizes || [])" :key="size.name || size">
                                    <span class="text-xs font-black bg-purple-50 text-purple-600 px-3.5 py-2 rounded-xl border border-purple-100/50" x-text="size.name || size"></span>
                                </template>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div x-show="selectedProduct.description">
                            <span class="text-xs font-black text-gray-400 mb-3 block mr-2 uppercase tracking-wider">الوصف</span>
                            <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 text-sm text-gray-600 leading-relaxed font-medium" x-html="selectedProduct.description"></div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="sticky bottom-0 bg-white/95 backdrop-blur-md border-t border-gray-100 p-6 flex flex-wrap items-center justify-between rounded-b-[2.5rem] gap-4 z-10">
                        <span class="text-xs font-bold text-gray-400">خيارات جلب واستيراد منتج Shein</span>
                        <div class="flex items-center gap-3">
                            <button @click="importProduct(selectedProduct)" :disabled="isImporting"
                                    class="bg-gray-900 hover:bg-black text-white px-6 py-3.5 rounded-2xl font-black text-xs hover:shadow-xl hover:shadow-gray-200 transition-all disabled:opacity-50 flex items-center gap-2">
                                <i class="fas fa-spinner fa-spin" x-show="isImporting"></i>
                                <i class="fas fa-download" x-show="!isImporting"></i>
                                جلب لـ Syncing Shein
                            </button>
                            <button @click="openDirectImportModal(selectedProduct)" :disabled="isImporting || isDirectImporting"
                                    class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-3.5 rounded-2xl font-black text-xs hover:shadow-xl hover:shadow-purple-100 transition-all disabled:opacity-50 flex items-center gap-2">
                                <i class="fas fa-file-import"></i>
                                استيراد مباشر للمتجر
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Direct Import Modal --}}
    <div x-show="showDirectImportModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
        <div x-show="showDirectImportModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="absolute inset-0 bg-gray-900/60 backdrop-blur-md" @click="showDirectImportModal = false"></div>
        
        <div x-show="showDirectImportModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="relative bg-white rounded-[2.5rem] w-full max-w-md shadow-2xl overflow-hidden z-10">
            
            <div class="p-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-black text-gray-900 flex items-center gap-3">
                        <span class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-import text-sm"></i>
                        </span>
                        استيراد مباشر للمتجر
                    </h3>
                    <button @click="showDirectImportModal = false" class="text-gray-300 hover:text-gray-950 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-3xl mb-8">
                    <div class="w-16 h-20 rounded-2xl overflow-hidden shadow-sm bg-white">
                        <img :src="importForm.product?.main_image_url || importForm.product?.image" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-bold text-gray-900 text-sm truncate" x-text="importForm.product?.name"></h4>
                        <span class="text-[10px] font-black text-gray-400" x-text="'Price: ' + (importForm.product?.price || '') + ' ' + (importForm.product?.currency || '')"></span>
                    </div>
                </div>

                <form @submit.prevent="submitDirectImport()" class="space-y-6">
                    <div>
                        <label class="text-xs font-black text-gray-400 mb-2 block mr-2 uppercase tracking-wider">التصنيف المستهدف</label>
                        <select x-model="importForm.category_id" required class="w-full rounded-2xl border-2 border-gray-50 bg-gray-50 py-3 px-4 focus:bg-white focus:border-purple-200 transition-all appearance-none cursor-pointer">
                            <option value="">اختر التصنيف...</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-black text-gray-400 mb-2 block mr-2 uppercase tracking-wider">السعر (EGP)</label>
                            <input type="number" step="0.01" x-model="importForm.price" required class="w-full rounded-2xl border-2 border-gray-50 bg-gray-50 py-3 px-4 focus:bg-white focus:border-purple-200 transition-all">
                        </div>
                        <div>
                            <label class="text-xs font-black text-gray-400 mb-2 block mr-2 uppercase tracking-wider">سعر العرض (اختياري)</label>
                            <input type="number" step="0.01" x-model="importForm.sale_price" class="w-full rounded-2xl border-2 border-gray-50 bg-gray-50 py-3 px-4 focus:bg-white focus:border-purple-200 transition-all">
                        </div>
                    </div>

                    <button type="submit" :disabled="isDirectImporting"
                            class="w-full py-4 bg-gray-900 text-white rounded-2xl font-black shadow-xl shadow-gray-200 hover:bg-black transition-all active:scale-[0.98] disabled:opacity-50 flex items-center justify-center gap-3">
                        <i class="fas fa-spinner fa-spin" x-show="isDirectImporting"></i>
                        <span x-text="isDirectImporting ? 'جاري الاستيراد...' : 'بدء الاستيراد المباشر'"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Products Grid --}}
    <div x-show="products.length > 0" x-cloak>
        <div class="flex items-center justify-between mb-6">
            <span class="text-sm font-black text-gray-500 bg-gray-50 px-4 py-2.5 rounded-2xl border border-gray-100">
                <i class="fas fa-box text-green-500 mr-1 animate-pulse"></i>
                تم العثور على <span x-text="products.length" class="text-green-600"></span> منتج متاح
            </span>
            <button @click="showDebug = !showDebug" class="text-xs font-bold text-gray-400 hover:text-purple-600 transition-colors flex items-center gap-1.5">
                <i class="fas fa-code"></i> استجابة المطورين (Debug)
            </button>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            <template x-for="(product, index) in products" :key="product.goods_id || index">
                <div class="group bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden transition-all duration-500 hover:shadow-2xl hover:shadow-green-100 hover:-translate-y-2 flex flex-col relative">
                    {{-- Image --}}
                    <div class="relative aspect-[3/4] bg-gray-50 overflow-hidden">
                        <img :src="product.main_image_url || product.image" :alt="product.name"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                        {{-- Badge --}}
                        <div class="absolute top-4 left-4">
                            <span class="text-[9px] font-black tracking-wider uppercase bg-green-50 text-green-700 border border-green-100/50 px-2.5 py-1 rounded-xl shadow-sm backdrop-blur-md">SHEIN API</span>
                        </div>
                        
                        {{-- Overlay --}}
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 backdrop-blur-[2px]">
                            <button @click="viewProduct(product)" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-900 hover:bg-green-600 hover:text-white transition-all transform translate-y-4 group-hover:translate-y-0 duration-300">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="mb-3">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-[10px] font-black text-gray-400">ID: <span class="font-mono" x-text="product.goods_id"></span></span>
                            </div>
                            <h3 class="text-sm font-bold text-gray-900 leading-snug line-clamp-2 min-h-[2.5rem] group-hover:text-green-600 transition-colors" x-text="product.name || 'بدون اسم'"></h3>
                        </div>

                        <div class="mt-auto">
                            {{-- Prices --}}
                            <div class="flex items-baseline gap-2 mb-4 pt-3 border-t border-gray-50">
                                <span class="text-base font-black text-gray-900" x-text="(product.sale_price || product.price || '—') + ' ' + (product.currency || '')"></span>
                                <span x-show="product.sale_price && product.price && product.sale_price != product.price"
                                      class="text-[10px] text-red-400 line-through font-bold" x-text="product.price + ' ' + (product.currency || '')"></span>
                            </div>

                            {{-- Action Row --}}
                            <div class="grid grid-cols-2 gap-2">
                                <button @click="importProduct(product)" :disabled="isImporting"
                                        class="py-2.5 bg-gray-950 text-white rounded-xl font-bold text-[10px] hover:bg-black active:scale-95 transition-all shadow-md">
                                    <i class="fas fa-download mr-1"></i> جلب للمزامنة
                                </button>
                                <button @click="openDirectImportModal(product)" :disabled="isImporting || isDirectImporting"
                                        class="py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl font-bold text-[10px] hover:shadow-purple-100 active:scale-95 transition-all shadow-md">
                                    <i class="fas fa-file-import mr-1"></i> استيراد للمتجر
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Empty State --}}
    <div x-show="!isLoading && products.length === 0 && searchDone" x-cloak
         class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-20 text-center">
            <div class="w-24 h-24 mx-auto bg-gradient-to-br from-green-50 to-teal-50 rounded-3xl flex items-center justify-center mb-6">
                <i class="fas fa-search text-4xl text-green-300"></i>
            </div>
            <h3 class="text-xl font-black text-gray-900 mb-2">لا توجد نتائج</h3>
            <p class="text-gray-400 font-medium">جرب البحث بكلمات مختلفة أو أدخل Goods ID مباشرة</p>
        </div>
    </div>

    {{-- Notification Toast --}}
    <div x-show="notification.show" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
         class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] min-w-[300px]">
        <div :class="notification.type === 'success' ? 'bg-gray-900 text-white shadow-green-500/20' : 'bg-red-600 text-white shadow-red-500/20'"
             class="px-6 py-4 rounded-[2rem] shadow-2xl flex items-center justify-center gap-3 border border-white/10 backdrop-blur-xl">
            <i class="fas" :class="notification.type === 'success' ? 'fa-check-circle text-green-400' : 'fa-exclamation-circle'"></i>
            <span class="font-bold text-sm" x-text="notification.message"></span>
        </div>
    </div>
</div>

@push('scripts')
<script>
function sheinBrowser() {
    return {
        searchKeyword: '',
        goodsIdInput: '',
        products: [],
        selectedProduct: null,
        rawResponse: null,
        isLoading: false,
        isImporting: false,
        isDirectImporting: false,
        searchDone: false,
        showDebug: false,
        showDirectImportModal: false,
        apiStatus: 'idle',
        notification: { show: false, message: '', type: 'success' },
        importForm: { product: null, category_id: '', price: '', sale_price: '' },

        get apiStatusText() {
            const texts = {
                'idle': 'غير متصل',
                'connecting': 'جاري الاتصال...',
                'connected': 'متصل بالسيرفر',
                'error': 'خطأ في الاتصال',
            };
            return texts[this.apiStatus] || 'غير معروف';
        },

        showNotification(message, type = 'success') {
            this.notification = { show: true, message, type };
            setTimeout(() => { this.notification.show = false; }, 4000);
        },

        openDirectImportModal(product) {
            if (!product) return;
            this.importForm.product = product;
            this.importForm.price = product.sale_price || product.price || '';
            this.importForm.sale_price = '';
            this.importForm.category_id = '';
            this.showDirectImportModal = true;
        },

        async submitDirectImport() {
            if (!this.importForm.product || !this.importForm.category_id || !this.importForm.price) {
                this.showNotification('يرجى ملء جميع الحقول المطلوبة', 'error');
                return;
            }
            this.isDirectImporting = true;
            const product = this.importForm.product;

            try {
                const res = await fetch('{{ route("control-style.shein.api-direct-import") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        goods_id: product.goods_id,
                        name: product.name,
                        description: product.description,
                        price: this.importForm.price,
                        sale_price: this.importForm.sale_price,
                        category_id: this.importForm.category_id,
                        currency: product.currency,
                        main_image_url: product.main_image_url || product.image,
                        image_urls: product.image_urls || [],
                        colors_json: product.colors || [],
                        sizes_json: product.sizes || [],
                        attributes_json: product.attributes || [],
                        color_images_json: product.color_images || [],
                        shein_category: product.category || 'API Import',
                        brand_name: product.brand_name || 'SHEIN',
                    }),
                });

                const data = await res.json();
                if (data.success) {
                    this.showNotification(data.message || 'تم الاستيراد للمتجر بنجاح!', 'success');
                    this.showDirectImportModal = false;
                    this.selectedProduct = null;
                } else {
                    this.showNotification(data.message || 'فشل الاستيراد المباشر', 'error');
                }
            } catch (error) {
                this.showNotification('خطأ: ' + error.message, 'error');
            } finally {
                this.isDirectImporting = false;
            }
        },

        async searchProducts() {
            if (!this.searchKeyword.trim()) return;
            this.isLoading = true;
            this.apiStatus = 'connecting';
            this.searchDone = false;

            try {
                const res = await fetch('{{ route("control-style.shein.api-search") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ keyword: this.searchKeyword, page: 1 }),
                });

                const data = await res.json();
                this.rawResponse = data;

                if (data.success && data.data) {
                    this.apiStatus = 'connected';
                    // Parse the response based on SHEIN API structure
                    this.products = this.parseSearchResults(data.data);
                } else {
                    this.apiStatus = 'error';
                    this.products = [];
                    this.showNotification(data.message || 'لا توجد نتائج', 'error');
                }
            } catch (error) {
                this.apiStatus = 'error';
                this.products = [];
                this.showNotification('خطأ في الاتصال: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
                this.searchDone = true;
            }
        },

        async fetchSingleProduct() {
            if (!this.goodsIdInput.trim()) return;
            this.isLoading = true;
            this.apiStatus = 'connecting';

            try {
                const res = await fetch('{{ route("control-style.shein.api-fetch-product") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ goods_id: this.goodsIdInput.trim() }),
                });

                const data = await res.json();
                this.rawResponse = data;

                if (data.success) {
                    this.apiStatus = 'connected';
                    const product = this.parseProductDetail(data.static_data, data.realtime_data, data.goods_id);
                    if (product) {
                        this.products = [product];
                        this.selectedProduct = product;
                    }
                } else {
                    this.apiStatus = 'error';
                    this.showNotification('لم يتم العثور على المنتج', 'error');
                }
            } catch (error) {
                this.apiStatus = 'error';
                this.showNotification('خطأ: ' + error.message, 'error');
            } finally {
                this.isLoading = false;
                this.searchDone = true;
            }
        },

        viewProduct(product) {
            this.selectedProduct = product;
        },

        async importProduct(product) {
            if (!product || !product.goods_id) return;
            this.isImporting = true;

            try {
                const res = await fetch('{{ route("control-style.shein.api-import") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        goods_id: product.goods_id,
                        name: product.name,
                        description: product.description,
                        price: product.price,
                        sale_price: product.sale_price,
                        currency: product.currency,
                        main_image_url: product.main_image_url || product.image,
                        image_urls: product.image_urls || [],
                        colors_json: product.colors || [],
                        sizes_json: product.sizes || [],
                        attributes_json: product.attributes || [],
                        color_images_json: product.color_images || [],
                        shein_category: product.category || 'API Import',
                        brand_name: product.brand_name || 'SHEIN',
                    }),
                });

                const data = await res.json();
                if (data.success) {
                    this.showNotification('✓ تم جلب المنتج إلى Syncing Shein بنجاح!', 'success');
                    this.selectedProduct = null;
                } else {
                    this.showNotification(data.message || 'فشل في جلب المنتج', 'error');
                }
            } catch (error) {
                this.showNotification('خطأ: ' + error.message, 'error');
            } finally {
                this.isImporting = false;
            }
        },

        parseSearchResults(data) {
            // Try to extract products from various possible response structures
            let items = [];

            if (data.info && data.info.products) {
                items = data.info.products;
            } else if (data.goods) {
                items = data.goods;
            } else if (data.products) {
                items = data.products;
            } else if (data.goodsList) {
                items = data.goodsList;
            } else if (Array.isArray(data)) {
                items = data;
            }

            return items.map(item => ({
                goods_id: item.goods_id || item.goodsId || item.id || '',
                name: item.goods_name || item.goodsName || item.name || item.title || '',
                price: item.retailPrice || item.retail_price || item.price || '',
                sale_price: item.salePrice || item.sale_price || '',
                currency: item.currency || 'SAR',
                main_image_url: item.goods_img || item.goodsImg || item.image || item.img || '',
                image: item.goods_img || item.goodsImg || item.image || item.img || '',
                image_urls: item.detail_image || item.images || [],
                category: item.cat_name || item.category || '',
                brand_name: item.brand_name || item.brandName || 'SHEIN',
                colors: item.colorList || item.colors || [],
                sizes: item.sizeList || item.sizes || [],
                attributes: item.attrList || item.attributes || [],
                color_images: item.colorImages || [],
                description: item.goods_desc || item.description || '',
            }));
        },

        parseProductDetail(staticData, realtimeData, goodsId) {
            if (!staticData) return null;

            const info = staticData.info || staticData.goodsInfo || staticData;
            const detail = staticData.detail || staticData.detailInfo || {};
            const realtime = realtimeData ? (realtimeData.info || realtimeData.goodsInfo || realtimeData) : {};

            return {
                goods_id: goodsId,
                name: info.goods_name || info.goodsName || info.name || '',
                price: realtime.retailPrice || info.retailPrice || info.retail_price || '',
                sale_price: realtime.salePrice || info.salePrice || info.sale_price || '',
                currency: realtime.currency || info.currency || 'SAR',
                main_image_url: info.goods_img || info.goodsImg || info.original_img || '',
                image_urls: (info.detail_image || info.goodsDetailsImgList || []).map(img => img.img || img.origin_image || img),
                category: info.cat_name || info.categoryName || '',
                brand_name: info.brand_name || info.brandName || 'SHEIN',
                colors: (info.colorList || info.color || []).map(c => ({
                    name: c.attr_name || c.name || c.color_name || '',
                    image: c.attr_image_url || c.goods_color_image || '',
                    goods_id: c.goods_id || '',
                })),
                sizes: (info.sizeList || info.size || []).map(s => ({
                    name: s.attr_name || s.name || s.size_name || '',
                    available: s.is_stock !== 0,
                })),
                attributes: (detail.attrList || detail.attr || []).map(a => ({
                    name: a.attr_name || a.name || '',
                    value: a.attr_value || a.value || '',
                })),
                color_images: {},
                description: detail.goods_desc || detail.description || info.goods_desc || '',
            };
        },
    };
}
</script>
@endpush

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    [x-cloak] { display: none !important; }
</style>
@endpush
@endsection
