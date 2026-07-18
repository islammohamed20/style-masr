@extends('layouts.frontend')

@section('title', 'حقائب نساء شي إن - Women Tote Bags')
@section('description', 'تسوق حقائب النساء من شي إن بأفضل الأسعار - نوفر لك خدمة الطلب والتوصيل')

@section('content')

{{-- ============================================================
     MOBILE FILTER BOTTOM SHEET (Alpine.js)
============================================================ --}}
<div x-data="{
    filterOpen: false,
    activeChips: [],
    toggleChip(val) {
        if (this.activeChips.includes(val)) {
            this.activeChips = this.activeChips.filter(c => c !== val);
        } else {
            this.activeChips.push(val);
        }
    }
}" class="relative">

    {{-- ========== FILTER CHIPS BAR (Mobile only) ========== --}}
    <div class="md:hidden sticky top-[68px] z-30 bg-white border-b border-gray-100 shadow-sm">
        <div class="flex items-center gap-2 px-4 py-3 overflow-x-auto scrollbar-hide" style="scrollbar-width:none;">
            {{-- All Filters Button --}}
            <button @click="filterOpen = true"
                class="flex-shrink-0 flex items-center gap-2 bg-primary-500 text-white text-sm font-semibold px-4 py-2 rounded-full shadow-md whitespace-nowrap">
                <i class="fas fa-sliders-h text-xs"></i>
                <span>الفلاتر</span>
            </button>

            {{-- Quick Sort Chips --}}
            <a href="{{ route('shein.browse', array_merge(request()->except('sort'), ['sort' => 'Price:Asc'])) }}"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      {{ request('sort') === 'Price:Asc' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500 hover:text-primary-600' }}">
                السعر: الأقل للأعلى
            </a>
            <a href="{{ route('shein.browse', array_merge(request()->except('sort'), ['sort' => 'Popularity:Desc'])) }}"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      {{ request('sort') === 'Popularity:Desc' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500' }}">
                الأكثر شعبية
            </a>
            <a href="{{ route('shein.browse', array_merge(request()->except('sort'), ['sort' => 'Price:Desc'])) }}"
               class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-full border whitespace-nowrap transition
                      {{ request('sort') === 'Price:Desc' ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-700 border-gray-200 hover:border-primary-500' }}">
                السعر: الأعلى للأقل
            </a>
        </div>
    </div>

    {{-- ========== BOTTOM SHEET OVERLAY ========== --}}
    <div x-show="filterOpen"
         class="fixed inset-0 bg-black/50 z-50 md:hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="filterOpen = false"
         x-cloak>
    </div>

    {{-- ========== BOTTOM SHEET PANEL ========== --}}
    <div x-show="filterOpen"
         class="fixed bottom-0 left-0 right-0 z-50 bg-white rounded-t-3xl shadow-2xl max-h-[85vh] overflow-y-auto md:hidden"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         x-cloak>

        {{-- Handle --}}
        <div class="flex justify-center pt-3 pb-2">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
        </div>

        <div class="flex items-center justify-between px-6 py-3 border-b border-gray-100">
            <h3 class="text-lg font-bold">تصفية النتائج</h3>
            <button @click="filterOpen = false" class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <div class="px-6 py-4">
            <form action="{{ route('shein.browse') }}" method="GET" id="mobile-filter-form">
                @if($keyword)
                    <input type="hidden" name="search" value="{{ $keyword }}">
                @endif

                {{-- Price Range --}}
                <div class="mb-6">
                    <h4 class="font-bold text-gray-800 mb-3">نطاق السعر</h4>
                    <div class="flex gap-3">
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">من (USD)</label>
                            <input type="number" name="min_price" placeholder="0"
                                   value="{{ request('min_price') }}"
                                   class="input-field text-sm py-2">
                        </div>
                        <div class="flex-1">
                            <label class="text-xs text-gray-500 mb-1 block">إلى (USD)</label>
                            <input type="number" name="max_price" placeholder="500"
                                   value="{{ request('max_price') }}"
                                   class="input-field text-sm py-2">
                        </div>
                    </div>
                </div>

                {{-- Sort --}}
                <div class="mb-6">
                    <h4 class="font-bold text-gray-800 mb-3">ترتيب حسب</h4>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach([
                            ['val' => 'Popularity:Desc', 'label' => 'الأكثر شعبية'],
                            ['val' => 'Price:Asc', 'label' => 'السعر: الأقل للأعلى'],
                            ['val' => 'Price:Desc', 'label' => 'السعر: الأعلى للأقل'],
                            ['val' => 'Default', 'label' => 'الافتراضي'],
                        ] as $sort)
                        <label class="cursor-pointer">
                            <input type="radio" name="sort" value="{{ $sort['val'] }}"
                                   {{ request('sort') === $sort['val'] ? 'checked' : '' }}
                                   class="hidden peer">
                            <span class="block text-center px-3 py-2 text-sm rounded-xl border border-gray-200 font-medium
                                         peer-checked:bg-primary-500 peer-checked:text-white peer-checked:border-primary-500
                                         hover:border-primary-400 transition">
                                {{ $sort['label'] }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3 pb-4">
                    <a href="{{ route('shein.browse') }}"
                       class="flex-1 text-center py-3 rounded-xl border border-gray-300 font-semibold text-gray-700 hover:bg-gray-50 transition">
                        إعادة تعيين
                    </a>
                    <button type="submit" @click="filterOpen = false"
                            class="flex-1 btn-primary py-3 rounded-xl">
                        عرض النتائج
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ========== MAIN CONTENT AREA ========== --}}
    <div class="container mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row gap-6">

            {{-- ===== DESKTOP SIDEBAR FILTER ===== --}}
            <aside class="hidden md:block w-64 flex-shrink-0">
                <div class="card p-5 sticky top-24">
                    <h3 class="font-bold text-lg mb-5 flex items-center gap-2">
                        <i class="fas fa-sliders-h text-primary-500"></i>
                        تصفية حسب
                    </h3>

                    <form action="{{ route('shein.browse') }}" method="GET">
                        @if($keyword)
                            <input type="hidden" name="search" value="{{ $keyword }}">
                        @endif

                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">نطاق السعر</h4>
                            <div class="flex gap-2 mb-3">
                                <input type="number" name="min_price" placeholder="من"
                                       value="{{ request('min_price') }}"
                                       class="input-field py-2 px-3 text-sm">
                                <input type="number" name="max_price" placeholder="إلى"
                                       value="{{ request('max_price') }}"
                                       class="input-field py-2 px-3 text-sm">
                            </div>
                            <button type="submit" class="btn-primary w-full py-2 text-sm">تطبيق</button>
                        </div>

                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">ترتيب حسب</h4>
                            <ul class="space-y-2">
                                <li>
                                    <a href="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Popularity:Desc'])) }}"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              {{ request('sort') === 'Popularity:Desc' || !request('sort')
                                                 ? 'bg-primary-50 text-primary-600 font-semibold'
                                                 : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600' }}">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        الأحدث أولاً
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Price:Asc'])) }}"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              {{ request('sort') === 'Price:Asc'
                                                 ? 'bg-primary-50 text-primary-600 font-semibold'
                                                 : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600' }}">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        السعر: الأقل للأعلى
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Price:Desc'])) }}"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              {{ request('sort') === 'Price:Desc'
                                                 ? 'bg-primary-50 text-primary-600 font-semibold'
                                                 : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600' }}">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        السعر: الأعلى للأقل
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {{-- Category Filter from DB --}}
                        @if(isset($categories) && count($categories) > 0)
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide">التصنيف</h4>
                            <ul class="space-y-1">
                                <li>
                                    <a href="{{ route('shein.browse', request()->except('category')) }}"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              {{ !request('category') ? 'bg-primary-50 text-primary-600 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600' }}">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        جميع التصنيفات
                                    </a>
                                </li>
                                @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('shein.browse', array_merge(request()->all(), ['category' => $cat->id])) }}"
                                       class="flex items-center gap-2 text-sm py-1.5 px-3 rounded-lg transition
                                              {{ request('category') == $cat->id ? 'bg-primary-50 text-primary-600 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-primary-600' }}">
                                        <i class="fas fa-circle text-[6px]"></i>
                                        {{ $cat->name_ar }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        @if(request()->hasAny(['min_price', 'max_price', 'sort', 'search']))
                        <a href="{{ route('shein.browse') }}" class="text-sm text-primary-600 hover:underline">
                            <i class="fas fa-times-circle mr-1"></i>
                            مسح الفلاتر
                        </a>
                        @endif
                    </form>
                </div>
            </aside>

            {{-- ===== PRODUCTS GRID ===== --}}
            <div class="flex-1">
                {{-- Desktop Toolbar --}}
                <div class="hidden md:flex card p-4 mb-5 justify-between items-center">
                    <p class="text-gray-600 text-sm">
                        عرض <span class="font-bold text-gray-900">{{ $paginator->total() ?? count($products ?? []) }}</span>
                        منتج
                    </p>
                    <select onchange="window.location.href=this.value" class="input-field py-2 text-sm w-auto">
                        <option value="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Popularity:Desc'])) }}" {{ request('sort') === 'Popularity:Desc' ? 'selected' : '' }}>الأكثر شعبية</option>
                        <option value="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Price:Asc'])) }}" {{ request('sort') === 'Price:Asc' ? 'selected' : '' }}>السعر: الأقل للأعلى</option>
                        <option value="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Price:Desc'])) }}" {{ request('sort') === 'Price:Desc' ? 'selected' : '' }}>السعر: الأعلى للأقل</option>
                        <option value="{{ route('shein.browse', array_merge(request()->all(), ['sort' => 'Default'])) }}" {{ request('sort') === 'Default' ? 'selected' : '' }}>الافتراضي</option>
                    </select>
                </div>

                @if($error)
                <div class="card p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-gray-300 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $error }}</h3>
                    <p class="text-gray-500 mb-6">جرب تغيير الفلاتر أو ابحثي عن منتجات أخرى</p>
                    <a href="{{ route('shein.browse') }}" class="btn-primary inline-block">عرض جميع المنتجات</a>
                </div>
                @elseif($products && count($products) > 0)
                {{-- Products Grid --}}
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-5">
                    @foreach($products as $product)
                    <div class="group relative bg-white rounded-2xl overflow-hidden shadow-soft hover:shadow-hover transition-all duration-300 border border-gray-50 flex flex-col">

                        {{-- Product Image --}}
                        <a href="{{ route('shein.product.show', ['itemId' => $product['goods_id'] ?? '']) }}" class="block relative overflow-hidden">
                            @if(isset($product['goods_img']))
                            <img src="{{ $product['goods_img'] }}"
                                 alt="{{ $product['goods_name'] ?? 'منتج' }}" loading="lazy"
                                 class="w-full h-48 md:h-64 object-cover group-hover:scale-105 transition duration-500">
                            @else
                            <div class="w-full h-48 md:h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <span class="text-xs">لا توجد صورة</span>
                            </div>
                            @endif

                            {{-- Badges --}}
                            <div class="absolute top-2 right-2 flex flex-col gap-1">
                                @if(isset($product['retailPrice']) && isset($product['salePrice']) && $product['salePrice']['amount'] < $product['retailPrice']['amount'])
                                <span class="bg-red-500 text-white text-[10px] md:text-xs font-bold px-2 py-0.5 rounded-full shadow">
                                    -{{ round((1 - ($product['salePrice']['amount'] / $product['retailPrice']['amount'])) * 100) }}%
                                </span>
                                @endif
                            </div>
                        </a>

                        {{-- Product Info --}}
                        <div class="p-3 md:p-4 flex flex-col flex-1">
                            <a href="{{ route('shein.product.show', ['itemId' => $product['goods_id'] ?? '']) }}"
                               class="font-semibold text-gray-800 text-sm md:text-base line-clamp-2 leading-snug mb-2 hover:text-primary-600 transition flex-1">
                                {{ $product['goods_name'] ?? 'منتج شي إن' }}
                            </a>

                            {{-- Rating --}}
                            @if(isset($product['comment_num']) && $product['comment_num'] > 0)
                            <div class="flex items-center gap-1 mb-2">
                                <div class="flex text-amber-400 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= round($product['comment_rank_average'] ?? 0) ? '' : ' opacity-30' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-[10px] text-gray-400">({{ $product['comment_num'] }})</span>
                            </div>
                            @endif

                            {{-- Price --}}
                            <div class="flex items-baseline gap-2 mb-3">
                                @if(!empty($product['price_egp']))
                                <span class="text-primary-500 font-bold text-base md:text-lg">{{ number_format($product['price_egp'], 0) }} ج.م</span>
                                <span class="text-gray-400 text-xs">{{ $product['salePrice']['amount'] ?? '' }} {{ $product['salePrice']['currency'] ?? '' }}</span>
                                @elseif(isset($product['salePrice']))
                                <span class="text-primary-500 font-bold text-base md:text-lg">{{ $product['salePrice']['amount'] ?? 0 }} {{ $product['salePrice']['currency'] ?? 'USD' }}</span>
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex gap-2 mt-auto">
                                {{-- Add to Cart --}}
                                <button 
                                    onclick="quickAddToCart('{{ $product['goods_id'] ?? '' }}', '{{ addslashes($product['goods_name'] ?? '') }}', {{ $product['salePrice']['amount'] ?? 0 }}, '{{ $product['goods_img'] ?? '' }}')"
                                    class="flex-1 bg-gray-900 hover:bg-gray-700 text-white text-xs md:text-sm font-semibold py-2 md:py-2.5 rounded-xl transition duration-300 flex items-center justify-center gap-1.5 shadow-sm">
                                    <i class="fas fa-shopping-bag text-xs"></i>
                                    <span class="hidden sm:inline">أضف للسلة</span>
                                    <span class="sm:hidden">شراء</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if(isset($paginator) && $paginator->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $paginator->links() }}
                </div>
                @endif

                @else
                <div class="card p-12 text-center">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-gray-300 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2 text-gray-800">لا توجد منتجات</h3>
                    <p class="text-gray-500 mb-6">لم يتم إضافة منتجات Shein بعد. تواصل مع الإدارة.</p>
                    <a href="{{ route('shein.browse') }}" class="btn-primary inline-block">تحديث الصفحة</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@push('scripts')
<script>
function quickAddToCart(itemId, name, price, image) {
    fetch('{{ route('shein.cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            item_id: itemId,
            name: name,
            price: price,
            image: image,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show toast notification
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse';
            toast.innerHTML = '<i class="fas fa-check-circle mr-2"></i>تم إضافة المنتج للسلة';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
            
            // Update cart count if visible
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = parseInt(cartCount.textContent) + 1;
            }
        } else {
            alert('حدث خطأ. حاول مرة أخرى');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ. حاول مرة أخرى');
    });
}
</script>
@endpush

@endsection
