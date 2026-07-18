@extends('layouts.frontend')

@section('title', ($product['info']['goods_name'] ?? 'منتج شي إن') . ' - Shein Product')
@section('description', strip_tags($product['detail']['goods_desc'] ?? 'اشتري منتجات شي إن الأصلية بأفضل الأسعار'))

@push('styles')
<style>
.thumb-btn        { transition: border-color .2s, box-shadow .2s; }
.thumb-btn.active { border-color: #b8860b; box-shadow: 0 0 0 3px rgba(184,134,11,.18); }
.main-img         { transition: opacity .3s ease; }
.main-img.loading { opacity: 0; }
.chip             { transition: all .15s; }
.chip.selected    { background:#1a1a1a; color:#fff; border-color:#1a1a1a; }
.chip:not(.selected):hover { border-color:#888; }
.tab-btn { position:relative; }
.tab-btn.active::after { content:''; position:absolute; bottom:-1px; right:0; left:0; height:2px; background:#b8860b; border-radius:2px; }
.star-filled { color:#f59e0b; }
.star-empty  { color:#d1d5db; }
.thin-scroll::-webkit-scrollbar       { width:4px; height:4px; }
.thin-scroll::-webkit-scrollbar-track { background:#f1f1f1; }
.thin-scroll::-webkit-scrollbar-thumb { background:#ccc; border-radius:4px; }
</style>
@endpush

@section('content')

{{-- BREADCRUMB --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-sm text-gray-500 flex-wrap" dir="rtl">
            <a href="{{ route('home') }}" class="hover:text-gray-800 transition">{{ __('messages.nav.home') }}</a>
            <i class="fas fa-chevron-left text-[9px] text-gray-300"></i>
            <a href="{{ route('shein.browse') }}" class="hover:text-gray-800 transition">منتجات شي إن</a>
            <i class="fas fa-chevron-left text-[9px] text-gray-300"></i>
            <span class="text-gray-800 font-medium truncate max-w-[200px] lg:max-w-none">{{ $product['info']['goods_name'] ?? 'منتج شي إن' }}</span>
        </nav>
    </div>
</div>

<div class="bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-start" dir="rtl">
            
            {{-- ====== GALLERY ====== --}}
            <div class="flex flex-col gap-3">
                @php
                    $mainImage = $product['detail']['goods_imgs'][0]['origin_image'] ?? $product['info']['goods_img'] ?? '';
                    $images = $product['detail']['goods_imgs'] ?? [];
                @endphp

                {{-- Main Image Card --}}
                <div class="relative group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 aspect-[3/4] cursor-zoom-in"
                     id="mainImageContainer"
                     onmousemove="zoomImage(event)" onmouseleave="resetZoom()" onmouseenter="initZoom()">

                    {{-- Badges --}}
                    <div class="absolute top-3 right-3 z-10 flex flex-col gap-2 pointer-events-none">
                        @if(isset($product['info']['retailPrice']) && isset($product['info']['salePrice']) && $product['info']['salePrice']['amount'] < $product['info']['retailPrice']['amount'])
                        <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">
                            خصم {{ round((1 - ($product['info']['salePrice']['amount'] / $product['info']['retailPrice']['amount'])) * 100) }}%
                        </span>
                        @endif
                        <span class="bg-black/75 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-sm flex items-center gap-1">
                            <i class="fas fa-shopping-bag"></i> منتج شي إن
                        </span>
                    </div>

                    {{-- Image --}}
                    @if($mainImage)
                    <img
                        id="mainProductImage"
                        src="{{ $mainImage }}"
                        alt="{{ $product['info']['goods_name'] ?? 'منتج' }}"
                        class="w-full h-full object-cover object-center main-img transition-transform duration-500 group-hover:scale-[1.02]"
                        onclick="openLightbox(currentImageIndex)"
                    >
                    @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                        <i class="fas fa-camera text-5xl mb-3"></i>
                        <span class="text-sm">لا توجد صورة</span>
                    </div>
                    @endif

                    {{-- Lens Overlay --}}
                    <div id="zoomLens" class="absolute pointer-events-none hidden bg-black/10 border border-black/20 z-10 rounded-xl"></div>
                    
                    {{-- Zoom Result Box --}}
                    <div id="zoomResult" class="absolute hidden bg-white shadow-2xl border border-gray-100 z-[60] overflow-hidden rounded-2xl" 
                         style="top: 0; right: 100%; margin-right: 24px; width: calc(100% + 40px); height: 100%;">
                         <img id="zoomedImage" src="{{ $mainImage }}" class="absolute max-w-none origin-top-left" style="pointer-events: none;">
                    </div>

                    {{-- Navigation Arrows (Mobile only) --}}
                    @if(count($images) > 1)
                    <button type="button" onclick="prevImage(event)" class="md:hidden absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full shadow-md flex items-center justify-center text-gray-700">
                        <i class="fas fa-chevron-left text-sm"></i>
                    </button>
                    <button type="button" onclick="nextImage(event)" class="md:hidden absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 rounded-full shadow-md flex items-center justify-center text-gray-700">
                        <i class="fas fa-chevron-right text-sm"></i>
                    </button>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @if(count($images) > 1)
                <div class="flex gap-2 overflow-x-auto thin-scroll pb-1" style="direction: rtl;">
                    @foreach($images as $index => $img)
                    <button type="button"
                            onmouseover="changeMainImage({{ $index }}, '{{ $img['origin_image'] ?? '' }}')"
                            onclick="changeMainImage({{ $index }}, '{{ $img['origin_image'] ?? '' }}')"
                            class="thumb-btn flex-shrink-0 w-16 h-20 rounded-xl overflow-hidden border-2 border-transparent transition-all focus:outline-none {{ $index === 0 ? 'active' : '' }}"
                            data-index="{{ $index }}">
                        <img src="{{ $img['thumbnail'] ?? $img['origin_image'] ?? '' }}" alt="صورة {{ $index + 1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
            {{-- /gallery --}}

            {{-- ====== DETAILS ====== --}}
            <div class="product-sticky flex flex-col gap-6 lg:gap-7">
                
                {{-- Header Area --}}
                <div class="flex flex-col gap-3">
                    <a href="{{ route('shein.browse') }}" class="text-sm font-bold text-amber-600 hover:text-amber-700 uppercase tracking-wide flex items-center gap-1.5 transition w-fit">
                        <i class="fas fa-shopping-bag"></i> منتجات شي إن الأصلية
                    </a>

                    <h1 class="text-2xl lg:text-3xl font-extrabold text-gray-900 leading-tight">
                        {{ $product['info']['goods_name'] ?? 'منتج شي إن' }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-y-2 gap-x-4 mt-1 text-sm">
                        @if(isset($product['info']['comment_num']) && $product['info']['comment_num'] > 0)
                        <div class="flex items-center gap-1.5 border-l border-gray-200 pl-4">
                            <div class="flex gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star text-[11px] {{ $i <= round($product['info']['comment_rank_average'] ?? 0) ? 'star-filled' : 'star-empty' }}"></i>
                                @endfor
                            </div>
                            <span class="text-gray-500 text-xs font-semibold">({{ $product['info']['comment_num'] }})</span>
                        </div>
                        @endif

                        <span class="text-gray-500 text-xs font-medium border-l border-gray-200 pl-4">الكود: <span class="font-mono text-gray-900">{{ $itemId }}</span></span>

                        <div class="flex items-center gap-2 text-xs font-bold text-emerald-600">
                            <span class="relative flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 bg-emerald-400"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                            </span>
                            متوفر في شي إن
                        </div>
                    </div>
                </div>

                {{-- Price Block --}}
                <div class="flex flex-col gap-4 py-5 border-y border-gray-100">
                    <div class="flex items-end gap-4">
                        <span class="text-4xl lg:text-5xl font-black text-gray-900 tracking-tight">
                            {{ $product['info']['salePrice']['amount'] ?? 0 }}
                            <span class="text-xl font-bold">{{ $product['info']['salePrice']['currency'] ?? 'USD' }}</span>
                        </span>

                        @if(isset($product['info']['retailPrice']) && $product['info']['salePrice']['amount'] < $product['info']['retailPrice']['amount'])
                        <span class="text-xl text-gray-400 line-through mb-1.5 font-medium">
                            {{ $product['info']['retailPrice']['amount'] ?? 0 }} {{ $product['info']['retailPrice']['currency'] ?? 'USD' }}
                        </span>
                        <span class="mb-2 text-xs font-bold bg-red-100 text-red-700 px-3 py-1 rounded-full border border-red-200">
                            خصم {{ round((1 - ($product['info']['salePrice']['amount'] / $product['info']['retailPrice']['amount'])) * 100) }}%
                        </span>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-1.5 text-xs text-red-600 font-medium">
                        <i class="fas fa-bolt text-[10px]"></i>
                        <span>سعر ترويجي حصري لفترة محدودة</span>
                    </div>
                </div>

                {{-- SHEIN Official Redirect Card --}}
                @if(isset($product['info']['goods_url']) && !empty($product['info']['goods_url']))
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 flex items-center justify-between gap-4">
                    <div class="text-right flex-1">
                        <h4 class="font-bold text-gray-800 text-sm mb-0.5">دليل المقاسات ومطابقتها</h4>
                        <p class="text-xs text-gray-500">افتح صفحة شي إن الرسمية للتأكد من المقاسات المناسبة والمزيد من التفاصيل.</p>
                    </div>
                    <a 
                        href="{{ $product['info']['goods_url'] }}" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="px-4 py-2 border-2 border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white rounded-xl transition text-xs font-bold whitespace-nowrap flex items-center gap-1.5"
                    >
                        <span>فتح في شي إن</span>
                        <i class="fas fa-external-link-alt text-[10px]"></i>
                    </a>
                </div>
                @endif

                {{-- Form Area --}}
                <form id="addToCartForm" class="flex flex-col gap-6">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $itemId }}">
                    <input type="hidden" name="name" value="{{ $product['info']['goods_name'] ?? '' }}">
                    <input type="hidden" name="price" value="{{ $product['info']['salePrice']['amount'] ?? 0 }}">
                    <input type="hidden" name="image" value="{{ $mainImage }}">
                    <input type="hidden" name="color" id="selectedColor" value="">
                    <input type="hidden" name="color_image" id="selectedColorImage" value="">

                    {{-- Colors Selector --}}
                    @if(isset($product['info']['colors']) && count($product['info']['colors']) > 0)
                    <div>
                        <label class="text-sm font-semibold text-gray-800 block mb-3">اللون المتاح</label>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product['info']['colors'] as $index => $color)
                            <button 
                                type="button"
                                onclick="selectColor({{ $index }}, '{{ $color['name'] }}', '{{ $color['image'] }}')"
                                class="color-btn relative w-12 h-12 rounded-xl overflow-hidden border-2 border-gray-200 hover:border-gray-800 transition-all duration-150 {{ $index === 0 ? 'ring-2 ring-black ring-offset-2 border-black' : '' }}"
                                data-index="{{ $index }}"
                            >
                                @if($color['image'])
                                <img src="{{ $color['image'] }}" alt="{{ $color['name'] }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full bg-neutral-100 flex items-center justify-center">
                                    <span class="text-[9px] text-neutral-600 px-1 truncate">{{ $color['name'] }}</span>
                                </div>
                                @endif
                            </button>
                            @endforeach
                        </div>
                        <p id="selectedColorName" class="text-xs text-gray-500 mt-2">
                            <span class="font-semibold text-gray-700">اللون المختار:</span> {{ $product['info']['colors'][0]['name'] ?? '' }}
                        </p>
                    </div>
                    @endif

                    {{-- Quantity Selector --}}
                    <div>
                        <label class="text-sm font-semibold text-gray-800 block mb-3">الكمية</label>
                        <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl overflow-hidden shadow-sm h-14 w-36">
                            <button type="button" onclick="changeQuantity(-1)" class="w-12 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition text-xl font-light">
                                −
                            </button>
                            <input 
                                type="number" 
                                name="quantity" 
                                id="quantity" 
                                value="1" 
                                min="1" 
                                class="w-12 text-center font-bold text-gray-900 text-lg bg-transparent focus:outline-none"
                                readonly
                            >
                            <button type="button" onclick="changeQuantity(1)" class="w-12 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition text-xl font-light">
                                +
                            </button>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button 
                            type="submit"
                            class="flex-1 bg-gray-900 hover:bg-black active:scale-[.98] text-white font-bold h-14 px-5 rounded-xl transition-all shadow-md hover:shadow-xl hover:shadow-gray-900/20 flex items-center justify-center gap-3 text-lg focus:outline-none"
                        >
                            <i class="fas fa-shopping-bag"></i>
                            أضف إلى حقيبة التسوق
                        </button>

                        <a 
                            href="{{ route('shein.browse') }}"
                            class="border-2 border-gray-200 hover:bg-gray-50 h-14 px-6 rounded-xl text-gray-700 font-bold transition flex items-center justify-center gap-2"
                        >
                            <i class="fas fa-arrow-right"></i>
                            العودة للمنتجات
                        </a>
                    </div>
                </form>

                {{-- Trust Badges --}}
                <div class="grid grid-cols-3 gap-3 pt-4 border-t border-gray-100 text-center">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-green-600 text-sm"></i>
                        </div>
                        <span class="text-xs text-gray-500 leading-tight">دفع آمن بالكامل</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-shipping-fast text-blue-600 text-sm"></i>
                        </div>
                        <span class="text-xs text-gray-500 leading-tight">توصيل شي إن خلال 10-20 يوم</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <i class="fas fa-undo-alt text-amber-600 text-sm"></i>
                        </div>
                        <span class="text-xs text-gray-500 leading-tight">إرجاع مرن وسهل</span>
                    </div>
                </div>

                {{-- Share --}}
                <div class="flex items-center gap-2 text-xs text-gray-400 pt-1" dir="rtl">
                    <span>مشاركة المنتج:</span>
                    <a href="https://wa.me/?text={{ urlencode(($product['info']['goods_name'] ?? 'منتج شي إن') . ' - ' . url()->current()) }}"
                       target="_blank" rel="noopener"
                       class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center hover:opacity-90 transition">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                       target="_blank" rel="noopener"
                       class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center hover:opacity-90 transition">
                        <i class="fab fa-facebook-f text-xs"></i>
                    </a>
                </div>

            </div>
            {{-- /details --}}

        </div>

        {{-- ====== TABS ====== --}}
        <div class="mt-12 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" dir="rtl">
            <div class="flex border-b border-gray-100 overflow-x-auto thin-scroll" id="tabsHeader">
                <button type="button" onclick="switchTab('desc')" id="tab-btn-desc"
                        class="tab-btn active whitespace-nowrap px-6 py-4 text-sm font-bold text-gray-900 transition">الوصف التفصيلي</button>
                
                @if(isset($product['detail']['productDetails']) && count($product['detail']['productDetails']) > 0)
                <button type="button" onclick="switchTab('specs')" id="tab-btn-specs"
                        class="tab-btn whitespace-nowrap px-6 py-4 text-sm text-gray-500 hover:text-gray-700 transition">المواصفات والسمات</button>
                @endif
                
                <button type="button" onclick="switchTab('shipping')" id="tab-btn-shipping"
                        class="tab-btn whitespace-nowrap px-6 py-4 text-sm text-gray-500 hover:text-gray-700 transition">تفاصيل الشحن والإرجاع</button>
                
                @if($reviews && isset($reviews['comments']) && count($reviews['comments']) > 0)
                <button type="button" onclick="switchTab('reviews')" id="tab-btn-reviews"
                        class="tab-btn whitespace-nowrap px-6 py-4 text-sm text-gray-500 hover:text-gray-700 transition">
                    تقييمات العملاء
                    <span class="me-1 bg-amber-100 text-amber-700 text-xs font-bold px-1.5 py-0.5 rounded-full">{{ count($reviews['comments']) }}</span>
                </button>
                @endif
            </div>

            {{-- Tab Contents --}}
            <div id="tab-content-desc" class="tab-content p-6 lg:p-8 text-sm text-gray-700 leading-relaxed">
                @if(isset($product['detail']['goods_desc']) && !empty($product['detail']['goods_desc']))
                    {!! nl2br(e($product['detail']['goods_desc'])) !!}
                @else
                    <p class="text-gray-400">لا يوجد وصف تفصيلي متاح للمنتج.</p>
                @endif
            </div>

            @if(isset($product['detail']['productDetails']) && count($product['detail']['productDetails']) > 0)
            <div id="tab-content-specs" class="tab-content hidden p-6 lg:p-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-0">
                    @foreach($product['detail']['productDetails'] as $detail)
                    <div class="flex items-center gap-3 py-3 border-b border-gray-50">
                        <span class="text-sm font-semibold text-gray-700 min-w-[120px]">{{ $detail['attr_name'] ?? '' }}</span>
                        <span class="text-sm text-gray-500">{{ $detail['attr_value'] ?? '' }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div id="tab-content-shipping" class="tab-content hidden p-6 lg:p-8 text-sm text-gray-700 leading-relaxed space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                        <i class="fas fa-truck text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">الشحن والتوصيل المباشر</p>
                        <p class="text-xs text-gray-500 mt-1">نقوم بطلب هذا المنتج خصيصاً لك من شي إن وتوصيله مباشرةً لعنوانك. يستغرق الشحن والتوصيل من 10 إلى 20 يوم عمل مع توفير رقم تتبع لشحنتك.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0">
                        <i class="fas fa-undo text-amber-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-sm">سياسة الإرجاع والتبديل المرنة</p>
                        <p class="text-xs text-gray-500 mt-1">يمكنك طلب إرجاع المنتجات غير المستخدمة في حال وجود أي عيوب مصنعية أو اختلاف في التفاصيل خلال فترة الاستلام.</p>
                    </div>
                </div>
            </div>

            @if($reviews && isset($reviews['comments']) && count($reviews['comments']) > 0)
            <div id="tab-content-reviews" class="tab-content hidden p-6 lg:p-8">
                <div class="flex flex-col gap-5">
                    @foreach(array_slice($reviews['comments'], 0, 10) as $review)
                    <div class="flex gap-4 pb-5 border-b border-gray-50 last:border-0 last:pb-0">
                        <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold flex-shrink-0 text-sm border border-gray-200">
                            {{ mb_substr($review['user_name'] ?? 'م', 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <span class="font-semibold text-gray-800 text-sm">{{ $review['user_name'] ?? 'مستخدم شي إن' }}</span>
                                <div class="flex gap-0.5">
                                    @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-[10px] {{ $i <= ($review['comment_rank'] ?? 0) ? 'star-filled' : 'star-empty' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            @if(isset($review['comment']))
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $review['comment'] }}</p>
                            @endif
                            @if(isset($review['comment_imgs']) && count($review['comment_imgs']) > 0)
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach(array_slice($review['comment_imgs'], 0, 4) as $img)
                                <img src="{{ $img['origin_img'] ?? '' }}" class="w-16 h-16 rounded-xl object-cover hover:opacity-90 transition-opacity border border-gray-100 cursor-pointer" alt="صورة التقييم" onclick="openLightboxImage('{{ $img['origin_img'] }}')">
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

    </div>
</div>

<script>
// Gallery state variables
let currentImageIndex = 0;
const images = @json(array_slice($images ?? [], 0, 15));

// Safe helper to update Color Label
function updateColorLabel(colorName) {
    const container = document.getElementById('selectedColorName');
    if (!container) return;
    
    // Clear and build secure structure programmatically to avoid HTML parsing errors
    container.textContent = '';
    
    const boldSpan = document.createElement('span');
    boldSpan.className = 'font-semibold text-gray-700';
    boldSpan.textContent = 'اللون المختار: ';
    
    const textNode = document.createTextNode(colorName);
    
    container.appendChild(boldSpan);
    container.appendChild(textNode);
}

function selectColor(index, colorName, colorImage) {
    // Update inputs
    const colorInput = document.getElementById('selectedColor');
    const colorImgInput = document.getElementById('selectedColorImage');
    if (colorInput) colorInput.value = colorName;
    if (colorImgInput) colorImgInput.value = colorImage;

    // Update label
    updateColorLabel(colorName);

    // Update button styles
    document.querySelectorAll('.color-btn').forEach(btn => {
        btn.classList.remove('ring-2', 'ring-black', 'ring-offset-2', 'border-black');
    });
    const selectedBtn = document.querySelector(`.color-btn[data-index="${index}"]`);
    if (selectedBtn) {
        selectedBtn.classList.add('ring-2', 'ring-black', 'ring-offset-2', 'border-black');
    }
}

function changeMainImage(index, imageUrl) {
    if (currentImageIndex === index) return;
    currentImageIndex = index;
    const mainImage = document.getElementById('mainProductImage');
    const zoomedImage = document.getElementById('zoomedImage');
    
    if (mainImage) {
        mainImage.style.opacity = '0.7';
        setTimeout(() => {
            mainImage.src = imageUrl;
            if (zoomedImage) zoomedImage.src = imageUrl;
            mainImage.style.opacity = '1';
        }, 50);
    }

    // Update thumbnail styles
    document.querySelectorAll('.thumb-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    const activeThumb = document.querySelector(`.thumb-btn[data-index="${index}"]`);
    if (activeThumb) {
        activeThumb.classList.add('active');
        activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
    }
}

function nextImage(event) {
    if (event) event.stopPropagation();
    if (images.length === 0) return;
    const nextIdx = (currentImageIndex + 1) % images.length;
    changeMainImage(nextIdx, images[nextIdx].origin_image);
}

// Left/Right swap for LTR layout representation
function prevImage(event) {
    if (event) event.stopPropagation();
    if (images.length === 0) return;
    const prevIdx = (currentImageIndex - 1 + images.length) % images.length;
    changeMainImage(prevIdx, images[prevIdx].origin_image);
}

// Lightbox modal builder using secure programmatic DOM methods to satisfy Trusted HTML rules
function openLightbox(index) {
    if (images.length === 0) return;
    
    const lightbox = document.createElement('div');
    lightbox.className = 'fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4';
    lightbox.onclick = closeLightbox;

    const img = document.createElement('img');
    img.src = images[index].origin_image;
    img.className = 'max-w-4xl max-h-[90vh] w-full object-contain rounded-xl select-none px-4';
    img.onclick = (e) => e.stopPropagation();

    // Close button
    const closeBtn = document.createElement('button');
    closeBtn.className = 'absolute top-4 right-4 w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition z-10';
    closeBtn.onclick = closeLightbox;
    const closeIcon = document.createElement('i');
    closeIcon.className = 'fas fa-times';
    closeBtn.appendChild(closeIcon);

    lightbox.appendChild(img);
    lightbox.appendChild(closeBtn);

    if (images.length > 1) {
        // Prev button
        const prevBtn = document.createElement('button');
        prevBtn.className = 'absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition';
        const prevIcon = document.createElement('i');
        prevIcon.className = 'fas fa-chevron-left';
        prevBtn.appendChild(prevIcon);
        prevBtn.onclick = (e) => {
            e.stopPropagation();
            index = (index - 1 + images.length) % images.length;
            img.src = images[index].origin_image;
            counterSpan.textContent = (index + 1) + ' / ' + images.length;
        };

        // Next button
        const nextBtn = document.createElement('button');
        nextBtn.className = 'absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition';
        const nextIcon = document.createElement('i');
        nextIcon.className = 'fas fa-chevron-right';
        nextBtn.appendChild(nextIcon);
        nextBtn.onclick = (e) => {
            e.stopPropagation();
            index = (index + 1) % images.length;
            img.src = images[index].origin_image;
            counterSpan.textContent = (index + 1) + ' / ' + images.length;
        };

        // Counter
        const counterDiv = document.createElement('div');
        counterDiv.className = 'absolute bottom-5 left-1/2 -translate-x-1/2 bg-black/50 text-white text-sm px-4 py-1.5 rounded-full';
        const counterSpan = document.createElement('span');
        counterSpan.textContent = (index + 1) + ' / ' + images.length;
        counterDiv.appendChild(counterSpan);

        lightbox.appendChild(prevBtn);
        lightbox.appendChild(nextBtn);
        lightbox.appendChild(counterDiv);
    }

    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';
}

function openLightboxImage(url) {
    const lightbox = document.createElement('div');
    lightbox.className = 'fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4';
    lightbox.onclick = closeLightbox;

    const img = document.createElement('img');
    img.src = url;
    img.className = 'max-w-4xl max-h-[90vh] w-full object-contain rounded-xl select-none px-4';
    img.onclick = (e) => e.stopPropagation();

    const closeBtn = document.createElement('button');
    closeBtn.className = 'absolute top-4 right-4 w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition z-10';
    closeBtn.onclick = closeLightbox;
    const closeIcon = document.createElement('i');
    closeIcon.className = 'fas fa-times';
    closeBtn.appendChild(closeIcon);

    lightbox.appendChild(img);
    lightbox.appendChild(closeBtn);
    document.body.appendChild(lightbox);
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.querySelector('.fixed.inset-0.bg-black\\/95');
    if (lightbox) {
        lightbox.remove();
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Quantity controls
function changeQuantity(delta) {
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        let currentValue = parseInt(quantityInput.value) || 1;
        let newValue = currentValue + delta;
        if (newValue >= 1) {
            quantityInput.value = newValue;
        }
    }
}

// Tab switcher script
function switchTab(tabId) {
    // Hide all contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });

    // Remove active styles from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active', 'text-gray-900', 'font-bold');
        btn.classList.add('text-gray-500', 'hover:text-gray-700');
    });

    // Show active content
    const activeContent = document.getElementById('tab-content-' + tabId);
    if (activeContent) activeContent.classList.remove('hidden');

    // Add active styles to clicked button
    const activeBtn = document.getElementById('tab-btn-' + tabId);
    if (activeBtn) {
        activeBtn.classList.remove('text-gray-500', 'hover:text-gray-700');
        activeBtn.classList.add('active', 'text-gray-900', 'font-bold');
    }
}

// External Image Zoom Logic
let zoomRaf;
const ZOOM_LEVEL = 2.5;

function initZoom() {
    if (window.innerWidth < 1024) return;
    
    const container = document.getElementById('mainImageContainer');
    const lens = document.getElementById('zoomLens');
    const result = document.getElementById('zoomResult');
    const zoomedImg = document.getElementById('zoomedImage');
    
    if (!container || !lens || !result || !zoomedImg) return;
    
    const containerRect = container.getBoundingClientRect();
    
    const lensWidth = containerRect.width / ZOOM_LEVEL;
    const lensHeight = containerRect.height / ZOOM_LEVEL;
    
    lens.style.width = lensWidth + 'px';
    lens.style.height = lensHeight + 'px';
    
    zoomedImg.style.width = (containerRect.width * ZOOM_LEVEL) + 'px';
    zoomedImg.style.height = (containerRect.height * ZOOM_LEVEL) + 'px';
    
    lens.classList.remove('hidden');
    result.classList.remove('hidden');
}

function zoomImage(event) {
    if (window.innerWidth < 1024) return;
    
    if (zoomRaf) cancelAnimationFrame(zoomRaf);
    
    zoomRaf = requestAnimationFrame(() => {
        const container = document.getElementById('mainImageContainer');
        const lens = document.getElementById('zoomLens');
        const zoomedImg = document.getElementById('zoomedImage');
        
        if (!container || !lens || !zoomedImg) return;
        
        const rect = container.getBoundingClientRect();
        
        let x = event.clientX - rect.left;
        let y = event.clientY - rect.top;
        
        const lensWidth = lens.offsetWidth;
        const lensHeight = lens.offsetHeight;
        
        let lensX = x - (lensWidth / 2);
        let lensY = y - (lensHeight / 2);
        
        if (lensX > rect.width - lensWidth) lensX = rect.width - lensWidth;
        if (lensX < 0) lensX = 0;
        if (lensY > rect.height - lensHeight) lensY = rect.height - lensHeight;
        if (lensY < 0) lensY = 0;
        
        lens.style.left = lensX + 'px';
        lens.style.top = lensY + 'px';
        
        zoomedImg.style.left = "-" + (lensX * ZOOM_LEVEL) + "px";
        zoomedImg.style.top = "-" + (lensY * ZOOM_LEVEL) + "px";
    });
}

function resetZoom() {
    if (zoomRaf) cancelAnimationFrame(zoomRaf);
    const lens = document.getElementById('zoomLens');
    const result = document.getElementById('zoomResult');
    
    if (lens) lens.classList.add('hidden');
    if (result) result.classList.add('hidden');
}

// Initial state and Form AJAX add to cart
document.addEventListener('DOMContentLoaded', function() {
    // Init Color selection inputs
    const firstColorBtn = document.querySelector('.color-btn[data-index="0"]');
    if (firstColorBtn) {
        const onclickAttr = firstColorBtn.getAttribute('onclick');
        if (onclickAttr) {
            const matches = [...onclickAttr.matchAll(/'([^']+)'/g)];
            if (matches.length >= 2) {
                const colorName = matches[0][1];
                const colorImage = matches[1][1];
                const colorInput = document.getElementById('selectedColor');
                const colorImgInput = document.getElementById('selectedColorImage');
                if (colorInput) colorInput.value = colorName;
                if (colorImgInput) colorImgInput.value = colorImage;
            }
        }
    }

    // Touch swipe support for main image card
    const el = document.getElementById('mainImageContainer');
    if (el) {
        let sx = 0;
        el.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
        el.addEventListener('touchend', e => {
            const dx = e.changedTouches[0].clientX - sx;
            if (Math.abs(dx) > 40) {
                dx > 0 ? prevImage() : nextImage();
            }
        }, { passive: true });
    }
});

document.getElementById('addToCartForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    
    fetch('{{ route('shein.cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert('✓ تم إضافة المنتج للسلة بنجاح!');
            window.location.href = '{{ route('cart.index') }}';
        } else {
            alert('حدث خطأ. حاول مرة أخرى');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ. حاول مرة أخرى');
    });
});
</script>

@endsection
