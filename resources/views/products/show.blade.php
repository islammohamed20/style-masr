@extends('layouts.frontend')

@section('title', localized($product, 'meta_title') ?? localized($product, 'name') . ' - Style Masr')

@push('styles')
<style>
.thumb-btn        { transition: border-color .2s, box-shadow .2s; }
.thumb-btn.active { border-color: #b8860b; box-shadow: 0 0 0 3px rgba(184,134,11,.18); }
.main-img         { transition: opacity .3s ease; }
.main-img.loading { opacity: 0; }
.chip             { transition: all .15s; }
.chip.selected    { background:#1a1a1a; color:#fff; border-color:#1a1a1a; }
.chip:not(.selected):hover { border-color:#888; }
.chip.out-of-stock { opacity:.4; cursor:not-allowed; text-decoration:line-through; }
@media(min-width:1024px){ .product-sticky { position:sticky; top:80px; } }
.thin-scroll::-webkit-scrollbar       { width:4px; height:4px; }
.thin-scroll::-webkit-scrollbar-track { background:#f1f1f1; }
.thin-scroll::-webkit-scrollbar-thumb { background:#ccc; border-radius:4px; }
.tab-btn { position:relative; }
.tab-btn.active::after { content:''; position:absolute; bottom:-1px; right:0; left:0; height:2px; background:#b8860b; border-radius:2px; }
.star-filled { color:#f59e0b; }
.star-empty  { color:#d1d5db; }
</style>
@endpush

@section('content')

{{-- BREADCRUMB --}}
<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-sm text-gray-500 flex-wrap" dir="rtl">
            <a href="{{ route('home') }}" class="hover:text-gray-800 transition">{{ __('messages.nav.home') }}</a>
            <i class="fas fa-chevron-left text-[9px] text-gray-300"></i>
            @if($product->category)
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-gray-800 transition">{{ $product->category->name_ar }}</a>
                <i class="fas fa-chevron-left text-[9px] text-gray-300"></i>
            @endif
            <span class="text-gray-800 font-medium truncate max-w-[200px] lg:max-w-none">{{ localized($product, 'name') }}</span>
        </nav>
    </div>
</div>

<div class="bg-gray-50 min-h-screen">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">

@php
    $allImages = collect();
    if ($product->images && $product->images->count()) {
        $allImages = $product->images->map(function($img) use ($product) {
            $imageUrl = str_starts_with($img->image_path, 'http')
                ? $img->image_path
                : asset('storage/' . $img->image_path);
            $thumbPath = $img->thumbnail_path ?? $img->image_path;
            $thumbUrl = str_starts_with($thumbPath, 'http')
                ? $thumbPath
                : asset('storage/' . $thumbPath);
            return [
                'url'   => $imageUrl,
                'thumb' => $thumbUrl,
                'alt'   => localized($img, 'alt_text') ?? localized($product, 'name'),
            ];
        });
    }
    if ($allImages->isEmpty() && $product->primaryImage) {
        $imageUrl = str_starts_with($product->primaryImage->image_path, 'http')
            ? $product->primaryImage->image_path
            : asset('storage/' . $product->primaryImage->image_path);
        $thumbPath = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
        $thumbUrl = str_starts_with($thumbPath, 'http')
            ? $thumbPath
            : asset('storage/' . $thumbPath);
        $allImages->push([
            'url'   => $imageUrl,
            'thumb' => $thumbUrl,
            'alt'   => localized($product, 'name'),
        ]);
    }
    $imagesJson = $allImages->values()->toJson();
    $firstImg   = $allImages->first()['url'] ?? '';
@endphp

<div x-data="productPage({
    images:      {{ $imagesJson ?: '[]' }},
    variantsMap: @js($variantsMap),
    variantAttrMap: @js($variantAttrMap),
    colorImagesMap: @js($colorImagesMap ?? []),
    productAttrGroups: @js(array_values($productAttrGroups)),
    basePrice:   {{ (float)$product->price }},
    baseSale:    {{ $product->sale_price ? (float)$product->sale_price : 'null' }},
    firstVariant: null,
    isSheinProduct: @js(str_starts_with($product->sku, 'SHEIN-')),
    productId: {{ $product->id }},
})">

{{-- 2-column grid --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-14 items-start" dir="rtl">

    {{-- ====== GALLERY ====== --}}
    <div class="flex flex-col gap-3">

        {{-- Main image container --}}
        <div class="relative group bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 aspect-[4/5] cursor-zoom-in"
             @click="lightboxOpen = true">

            {{-- Badges --}}
            <div class="absolute top-3 right-3 z-10 flex flex-col gap-2 pointer-events-none">
                @if($product->sale_price)
                <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">
                    {{ __('messages.product.save') }} {{ $product->discount_percentage }}%
                </span>
                @endif
                @if($product->is_new ?? false)
                <span class="bg-emerald-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">{{ __('messages.products.new') }}</span>
                @endif
            </div>


            {{-- Image --}}
            @if($firstImg)
            <img :src="images[activeIndex]?.url ?? '{{ $firstImg }}'"
                 :alt="images[activeIndex]?.alt ?? '{{ addslashes(localized($product, 'name')) }}'"
                 class="w-full h-full object-cover object-center main-img transition-transform duration-500 group-hover:scale-[1.02]"
                 :class="{ loading: imgLoading }"
                 @load="imgLoading = false"
                 loading="eager" decoding="async">
            @else
            <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                <i class="fas fa-camera text-5xl mb-3"></i>
                <span class="text-sm">لا توجد صورة</span>
            </div>
            @endif

            {{-- Nav arrows --}}
            <template x-if="images.length > 1">
                <div>
                    <button type="button" @click.stop="prevImage()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full shadow-md flex items-center justify-center text-gray-700 transition opacity-0 group-hover:opacity-100">
                        <i class="fas fa-chevron-right text-sm"></i>
                    </button>
                    <button type="button" @click.stop="nextImage()"
                            class="absolute start-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/80 hover:bg-white rounded-full shadow-md flex items-center justify-center text-gray-700 transition opacity-0 group-hover:opacity-100">
                        <i class="fas fa-chevron-left text-sm"></i>
                    </button>
                    {{-- Dots --}}
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5">
                        <template x-for="(img, i) in images" :key="i">
                            <button type="button" @click.stop="goToImage(i)"
                                    :class="activeIndex === i ? 'bg-white w-5' : 'bg-white/50 w-2'"
                                    class="h-2 rounded-full transition-all duration-300"></button>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- Thumbnails --}}
        @if($allImages->count() > 1)
        <div class="flex gap-2 overflow-x-auto thin-scroll pb-1">
            @foreach($allImages as $idx => $img)
            <button type="button"
                    @click="goToImage({{ $idx }})"
                    :class="activeIndex === {{ $idx }} ? 'active' : ''"
                    class="thumb-btn flex-shrink-0 w-16 h-16 lg:w-20 lg:h-20 rounded-xl overflow-hidden border-2 border-gray-200 focus:outline-none">
                <img src="{{ $img['thumb'] }}" alt="{{ $img['alt'] }}" loading="lazy"
                     class="w-full h-full object-cover">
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
            @if($product->brand)
            <a href="{{ route('products.index', ['brand' => $product->brand->slug]) }}" class="text-sm font-bold text-amber-600 hover:text-amber-700 uppercase tracking-wide flex items-center gap-1.5 transition w-fit">
                {{ localized($product->brand, 'name') }}
            </a>
            @endif

            <h1 class="text-2xl lg:text-4xl font-extrabold text-gray-900 leading-tight">{{ localized($product, 'name') }}</h1>

            <div class="flex flex-wrap items-center gap-y-2 gap-x-4 mt-1 text-sm">
                @if($product->rating)
                <div class="flex items-center gap-1.5 border-l border-gray-200 pl-4">
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star text-[11px] {{ $i <= round($product->rating) ? 'star-filled' : 'star-empty' }}"></i>
                        @endfor
                    </div>
                    <span class="text-gray-500 text-xs font-semibold">({{ $product->reviews_count ?? $product->approvedReviews?->count() ?? 0 }})</span>
                </div>
                @endif
                @if($product->sku)
                <span class="text-gray-500 text-xs font-medium {{ $product->rating ? 'border-l border-gray-200 pl-4' : '' }}">كود: <span class="font-mono text-gray-900">{{ $product->sku }}</span></span>
                @endif
                <div class="flex items-center gap-2 text-xs font-bold {{ ($product->stock_quantity ?? 0) > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ ($product->stock_quantity ?? 0) > 0 ? 'bg-emerald-400' : 'bg-red-400' }}"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 {{ ($product->stock_quantity ?? 0) > 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    </span>
                    {{ ($product->stock_quantity ?? 0) > 0 ? __('messages.product.in_stock') : __('messages.product.out_of_stock') }}
                </div>
            </div>
        </div>

        {{-- Price & Desc --}}
        <div class="flex flex-col gap-4 py-5 border-y border-gray-100">
            <div class="flex items-end gap-4">
                <span class="text-4xl lg:text-5xl font-black text-gray-900 tracking-tight" x-text="displayPrice + ' ج.م'">
                    {{ number_format($product->sale_price ?? $product->price) }} ج.م
                </span>
                <template x-if="displayOldPrice">
                    <span class="text-xl text-gray-400 line-through mb-1.5 font-medium" x-text="displayOldPrice + ' ج.م'"></span>
                </template>
                @if($product->sale_price && !$product->variants->count())
                <span class="mb-2 text-xs font-bold bg-red-100 text-red-700 px-3 py-1 rounded-full border border-red-200">خصم {{ $product->discount_percentage }}%</span>
                @endif
            </div>

            @if(localized($product, 'short_description'))
            <p class="text-gray-500 text-base leading-relaxed">{{ localized($product, 'short_description') }}</p>
            @endif
        </div>

        {{-- FORM --}}
        <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col gap-6" @submit.prevent="handleAddToCart($event)" data-alpine-form>
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="variant_id" :value="selectedVariant">
            <input type="hidden" name="quantity"   :value="qty">

                        {{-- Attribute Selectors --}}
            {{-- Server-rendered attributes (for products with stored variants) --}}
            @if(!empty($productAttrGroups))
            <div class="space-y-4">
                @foreach($productAttrGroups as $group)
                <div>
                    <label class="text-sm font-semibold text-gray-800 block mb-2">
                        {{ $group['name_ar'] }}
                        <span class="font-normal text-amber-700 text-xs me-1" x-text="selectedAttrLabels[{{ $group['id'] }}] ? '— ' + selectedAttrLabels[{{ $group['id'] }}] : ''"></span>
                        @if($group['type'] !== 'color' && str_contains(strtolower($group['name_ar'] ?? ''), 'مقاس'))
                        <a href="#" @click.prevent="sizeGuideOpen = true" class="text-xs text-[#C9A84C] hover:underline font-normal me-2">دليل المقاسات</a>
                        @endif
                    </label>
                    @if($group['type'] === 'color')
                    {{-- Color circles --}}
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($group['values'] as $valId => $val)
                        @if(!empty($val['color_code']))
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, '{{ $val['value_ar'] }}')"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }}
                                        ? 'ring-2 ring-offset-2 ring-[#C9A84C] scale-110'
                                        : 'ring-1 ring-offset-1 ring-gray-300 hover:scale-105',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-30 cursor-not-allowed line-through' : ''
                                ]"
                                class="w-9 h-9 rounded-full transition-all duration-200 shadow-sm focus:outline-none flex-shrink-0"
                                style="background: {{ $val['color_code'] }}"
                                title="{{ $val['value_ar'] }}">
                        </button>
                        @else
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, '{{ $val['value_ar'] }}')"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }} ? 'selected' : '',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-40 cursor-not-allowed' : ''
                                ]"
                                class="chip px-4 py-2 rounded-xl border-2 border-gray-200 text-sm font-semibold bg-white focus:outline-none">
                            {{ $val['value_ar'] }}
                        </button>
                        @endif
                        @endforeach
                    </div>
                    @else
                    {{-- Size / other chips --}}
                    <div class="flex flex-wrap gap-2">
                        @foreach($group['values'] as $valId => $val)
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, '{{ $val['value_ar'] }}')"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }} ? 'selected' : '',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-40 cursor-not-allowed line-through' : ''
                                ]"
                                class="chip px-4 py-2 rounded-xl border-2 border-gray-200 text-sm font-semibold bg-white focus:outline-none">
                            {{ $val['value_ar'] }}
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @elseif(str_starts_with($product->sku, 'SHEIN-'))
            {{-- Live-loaded attributes for SHEIN Hybrid products --}}
            <div class="space-y-4">
                {{-- Loading state --}}
                <div x-show="liveLoading" class="space-y-3">
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <i class="fas fa-spinner fa-spin text-[#C9A84C]"></i>
                        <span>جاري تحميل الألوان والمقاسات...</span>
                    </div>
                    <div class="flex gap-2 animate-pulse">
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                    </div>
                </div>

                {{-- Error state --}}
                <div x-show="liveError && !liveLoading" class="text-sm text-gray-400 bg-gray-50 rounded-xl p-3">
                    <i class="fas fa-info-circle me-1"></i>
                    <span x-text="liveError"></span>
                </div>

                {{-- Live colors --}}
                <div x-show="!liveLoading && liveColors.length > 0">
                    <label class="text-sm font-semibold text-gray-800 block mb-2">
                        اللون
                        <span class="font-normal text-amber-700 text-xs me-1" x-text="liveSelectedColor ? '— ' + liveSelectedColor : ''"></span>
                    </label>
                    <div class="flex flex-wrap gap-2.5">
                        <template x-for="(color, idx) in liveColors" :key="idx">
                            <button type="button"
                                    @click="selectLiveColor(idx)"
                                    :class="liveSelectedColorIdx === idx ? 'ring-2 ring-offset-2 ring-[#C9A84C] scale-110' : 'ring-1 ring-offset-1 ring-gray-300 hover:scale-105'"
                                    class="w-9 h-9 rounded-full transition-all duration-200 shadow-sm focus:outline-none flex-shrink-0 overflow-hidden"
                                    :title="color">
                                <img x-show="liveColorImages[idx]" :src="liveColorImages[idx]" class="w-full h-full object-cover" :alt="color">
                                <div x-show="!liveColorImages[idx]" class="w-full h-full bg-gray-200 flex items-center justify-center text-[8px] font-bold text-gray-600" x-text="color.substring(0,2)"></div>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Live sizes --}}
                <div x-show="!liveLoading && liveSizes.length > 0">
                    <label class="text-sm font-semibold text-gray-800 block mb-2">
                        المقاس
                        <span class="font-normal text-amber-700 text-xs me-1" x-text="liveSelectedSize ? '— ' + liveSelectedSize : ''"></span>
                        <a href="#" @click.prevent="sizeGuideOpen = true" class="text-xs text-[#C9A84C] hover:underline font-normal me-2">دليل المقاسات</a>
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(size, idx) in liveSizes" :key="idx">
                            <button type="button"
                                    @click="selectLiveSize(idx)"
                                    :class="liveSelectedSizeIdx === idx ? 'selected' : ''"
                                    class="chip px-4 py-2 rounded-xl border-2 border-gray-200 text-sm font-semibold bg-white focus:outline-none">
                                <span x-text="size"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            @endif

            <p x-show="validationMessage" x-text="validationMessage" class="text-sm font-semibold text-red-600"></p>

{{-- Qty + Add to cart --}}
            {{-- Quantity selector --}}
            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold text-gray-700">الكمية:</span>
                <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl overflow-hidden shadow-sm h-11">
                    <button type="button" @click="qty = Math.max(1, qty - 1)"
                            class="w-11 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition text-xl font-light">
                        −
                    </button>
                    <span x-text="qty" class="w-10 text-center font-bold text-gray-900 text-base select-none"></span>
                    <button type="button" @click="qty++"
                            class="w-11 h-full flex items-center justify-center text-gray-500 hover:bg-gray-200 hover:text-gray-900 transition text-xl font-light">
                        +
                    </button>
                </div>
            </div>

            {{-- CTA Buttons row --}}
            <div class="flex flex-wrap sm:flex-nowrap items-stretch gap-3">

                {{-- Add to Cart --}}
                <button type="submit"
                        class="btn-cart flex-1 bg-gray-900 hover:bg-black active:scale-[.98] text-white font-bold h-14 px-5 rounded-xl transition-all shadow-md hover:shadow-xl hover:shadow-gray-900/20 flex items-center justify-center gap-3 text-base focus:outline-none">
                    <i class="fas fa-shopping-bag"></i>
                    {{ __('messages.product.add_to_cart') }}
                </button>

                {{-- Buy Now --}}
                <button type="button"
                        @click="handleBuyNow($event)"
                        class="flex-1 bg-[#C9A84C] hover:bg-[#A88A3A] active:scale-[.98] text-white font-bold h-14 px-5 rounded-xl transition-all shadow-md hover:shadow-xl hover:shadow-[#C9A84C]/30 flex items-center justify-center gap-3 text-base focus:outline-none">
                    <i class="fas fa-bolt"></i>
                    اشتري الآن
                </button>

                {{-- Wishlist --}}
                @auth
                <button type="button"
                        @click="toggleWishlist($event)"
                        class="w-14 h-14 flex-shrink-0 rounded-xl border-2 flex items-center justify-center transition-all
                               {{ $inWishlist ? 'border-red-300 bg-red-50 text-red-500' : 'border-gray-200 bg-white text-gray-400 hover:border-red-300 hover:text-red-500 hover:bg-red-50' }}">
                    <i class="fas fa-heart text-xl"></i>
                </button>
                @else
                <a href="{{ route('login') }}"
                   class="w-14 h-14 flex-shrink-0 rounded-xl border-2 border-gray-200 bg-white flex items-center justify-center text-gray-400 hover:border-red-300 hover:text-red-500 hover:bg-red-50 transition-all">
                    <i class="fas fa-heart text-xl"></i>
                </a>
                @endauth
            </div>
        </form>

        {{-- Trust badges --}}
        <div class="grid grid-cols-3 gap-3 pt-4 border-t border-gray-100 text-center">
            <div class="flex flex-col items-center gap-1.5">
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center">
                    <i class="fas fa-shield-alt text-green-600 text-sm"></i>
                </div>
                <span class="text-xs text-gray-500 leading-tight">{{ __('messages.product.payment_secure') }}</span>
            </div>
            <div class="flex flex-col items-center gap-1.5">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center">
                    <i class="fas fa-shipping-fast text-blue-600 text-sm"></i>
                </div>
                <span class="text-xs text-gray-500 leading-tight">شحن سريع</span>
            </div>
            <div class="flex flex-col items-center gap-1.5">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <i class="fas fa-undo-alt text-amber-600 text-sm"></i>
                </div>
                <span class="text-xs text-gray-500 leading-tight">{{ __('messages.product.easy_returns') }}</span>
            </div>
        </div>

        {{-- Share --}}
        <div class="flex items-center gap-2 text-xs text-gray-400 pt-1" dir="rtl">
            <span>{{ __('messages.product.share') }}:</span>
            <a href="https://wa.me/?text={{ urlencode(localized($product, 'name') . ' - ' . url()->current()) }}"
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
{{-- /2-col grid --}}


{{-- ====== TABS ====== --}}
<div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" dir="rtl"
     x-data="{ activeTab: 'desc' }">

    <div class="flex border-b border-gray-100 overflow-x-auto thin-scroll">
        <button type="button" @click="activeTab = 'desc'"
                :class="activeTab === 'desc' ? 'active text-gray-900 font-bold' : 'text-gray-500 hover:text-gray-700'"
                class="tab-btn whitespace-nowrap px-6 py-4 text-sm transition">{{ __('messages.product.description') }}</button>
        @if($product->attributes && $product->attributes->count())
        <button type="button" @click="activeTab = 'specs'"
                :class="activeTab === 'specs' ? 'active text-gray-900 font-bold' : 'text-gray-500 hover:text-gray-700'"
                class="tab-btn whitespace-nowrap px-6 py-4 text-sm transition">{{ __('messages.product.specifications') }}</button>
        @endif
        <button type="button" @click="activeTab = 'reviews'"
                :class="activeTab === 'reviews' ? 'active text-gray-900 font-bold' : 'text-gray-500 hover:text-gray-700'"
                class="tab-btn whitespace-nowrap px-6 py-4 text-sm transition">
            {{ __('messages.product.reviews') }}
            @if(($product->approvedReviews?->count() ?? 0) > 0)
            <span class="me-1 bg-amber-100 text-amber-700 text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $product->approvedReviews->count() }}</span>
            @endif
        </button>
    </div>

    <div x-show="activeTab === 'desc'" class="p-6 lg:p-8 text-sm text-gray-700 leading-relaxed">
        @if(localized($product, 'description'))
            {!! nl2br(e(localized($product, 'description'))) !!}
        @else
            <p class="text-gray-400">{{ __('messages.product.no_description') }}</p>
        @endif
    </div>

    @if($product->attributes && $product->attributes->count())
    <div x-show="activeTab === 'specs'" x-cloak class="p-6 lg:p-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-0">
            @foreach($product->attributes as $attr)
            <div class="flex items-center gap-3 py-3 border-b border-gray-50">
                <span class="text-sm font-semibold text-gray-700 min-w-[120px]">{{ localized($attr->attribute, 'name') ?? '' }}</span>
                <span class="text-sm text-gray-500">{{ localized($attr, 'value') ?? $attr->value ?? '' }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div x-show="activeTab === 'reviews'" x-cloak class="p-6 lg:p-8">
        @if($product->approvedReviews && $product->approvedReviews->count())
        <div class="flex flex-col gap-5">
            @foreach($product->approvedReviews->take(5) as $review)
            <div class="flex gap-4 pb-5 border-b border-gray-50 last:border-0 last:pb-0">
                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold flex-shrink-0 text-sm">
                    {{ mb_substr($review->user?->name ?? 'م', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="font-semibold text-gray-800 text-sm">{{ $review->user?->name ?? 'مستخدم' }}</span>
                        <div class="flex gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-[10px] {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}"></i>
                            @endfor
                        </div>
                        <span class="text-xs text-gray-400 me-auto">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ localized($review, 'comment') ?? '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <i class="far fa-comment-dots text-4xl mb-3 block"></i>
            <p class="text-sm">{{ __('messages.product.no_reviews') }}</p>
        </div>
        @endif

        {{-- Related Products inside reviews tab --}}
        @if($relatedProducts && $relatedProducts->isNotEmpty())
        <div class="mt-10 pt-8 border-t border-gray-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-gray-900">{{ __('messages.product.related_products') }}</h3>
                <a href="{{ route('products.index', ['category' => $product->category?->slug]) }}"
                   class="text-sm text-amber-700 hover:text-amber-800 flex items-center gap-1.5 transition">
                    {{ __('messages.home.view_all') }} <i class="fas fa-arrow-left text-xs"></i>
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($relatedProducts as $rp)
                @include('partials.product-card', ['product' => $rp])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
    @include("partials.review-form")

</div>
</div>


{{-- ====== LIGHTBOX ====== --}}
<div x-show="lightboxOpen"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="lightboxOpen = false"
     @click.self="lightboxOpen = false"
     class="fixed inset-0 z-[9999] bg-black/95 flex items-center justify-center"
     style="display:none;">
    <button @click="lightboxOpen = false"
            class="absolute top-4 end-4 w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition z-10">
        <i class="fas fa-times"></i>
    </button>
    <img :src="images[activeIndex]?.url ?? '{{ $firstImg }}'"
         class="max-w-4xl max-h-[90vh] w-full object-contain rounded-xl select-none px-4" @click.stop>
    <template x-if="images.length > 1">
        <div>
            <button @click.stop="prevImage()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition">
                <i class="fas fa-chevron-right"></i>
            </button>
            <button @click.stop="nextImage()"
                    class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 bg-black/50 text-white text-sm px-4 py-1.5 rounded-full">
                <span x-text="(activeIndex + 1) + ' / ' + images.length"></span>
            </div>
        </div>
    </template>
</div>


{{-- ====== SIZE GUIDE MODAL ====== --}}
<div x-show="sizeGuideOpen"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="sizeGuideOpen = false"
     @click.self="sizeGuideOpen = false"
     class="fixed inset-0 z-[9998] bg-black/60 flex items-center justify-center p-4"
     style="display:none;">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[85vh] overflow-y-auto thin-scroll" @click.stop dir="rtl">
        <div class="flex items-center justify-between p-5 border-b border-gray-100 sticky top-0 bg-white z-10">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-ruler-combined text-amber-600"></i> دليل {{ __('messages.product.size') }}ات
            </h3>
            <button @click="sizeGuideOpen = false"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>
        <div class="p-5">
            <p class="text-sm text-gray-500 mb-4">{{ __('messages.product.size_guide_desc') }}</p>
            <div class="overflow-x-auto thin-scroll">
                <table class="w-full text-sm text-center border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border border-gray-200 px-3 py-2.5 text-right font-semibold text-gray-700">{{ __('messages.product.size') }}</th>
                            <th class="border border-gray-200 px-3 py-2.5 font-semibold text-gray-700">{{ __('messages.product.bust_cm') }}</th>
                            <th class="border border-gray-200 px-3 py-2.5 font-semibold text-gray-700">{{ __('messages.product.waist_cm') }}</th>
                            <th class="border border-gray-200 px-3 py-2.5 font-semibold text-gray-700">{{ __('messages.product.hips_cm') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['XS','80-84','60-64','86-90'],
                            ['S', '84-88','64-68','90-94'],
                            ['M', '88-92','68-72','94-98'],
                            ['L', '92-96','72-76','98-102'],
                            ['XL','96-100','76-80','102-106'],
                            ['XXL','100-104','80-84','106-110'],
                        ] as [$sz,$ch,$wa,$hi])
                        <tr class="hover:bg-amber-50 transition">
                            <td class="border border-gray-200 px-3 py-2.5 font-bold text-right text-gray-800">{{ $sz }}</td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $ch }}</td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $wa }}</td>
                            <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $hi }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-400 mt-3">* {{ __('messages.product.size') }}ات تقريبية وقد تختلف قليلا حسب الخامة والتصميم.</p>
        </div>
    </div>
</div>


{{-- ====== STICKY MOBILE BOTTOM BAR ====== --}}
<div x-data="{ visible: false }"
     @scroll.window="visible = window.scrollY > 400"
     x-show="visible"
     x-transition:enter="transition duration-300 ease-out"
     x-transition:enter-start="translate-y-full opacity-0"
     x-transition:enter-end="translate-y-0 opacity-100"
     x-transition:leave="transition duration-200 ease-in"
     x-transition:leave-start="translate-y-0 opacity-100"
     x-transition:leave-end="translate-y-full opacity-0"
     class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white border-t border-gray-200 shadow-[0_-4px_20px_rgba(0,0,0,0.08)]"
     style="display:none;">
    <div class="flex items-center gap-3 p-3 max-w-lg mx-auto" dir="rtl">
        <div class="flex-1 min-w-0">
            <p class="text-xs text-gray-500 truncate">{{ localized($product, 'name') }}</p>
            <p class="text-base font-black text-gray-900">{{ number_format($product->sale_price ?? $product->price) }} ج.م</p>
        </div>
        <form action="{{ route('cart.add') }}" method="POST" class="flex gap-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            @if($product->variants->first())
            <input type="hidden" name="variant_id" value="{{ $product->variants->first()->id }}">
            @endif
            <button type="submit"
                    class="bg-gray-900 hover:bg-gray-800 text-white font-bold px-5 py-3 rounded-xl text-sm flex items-center gap-2 transition shadow">
                <i class="fas fa-shopping-bag"></i> أضف للسلة
            </button>
        </form>
    </div>
</div>

</div>

@endsection

@push('scripts')
<script>
function productPage({ images, variantsMap, variantAttrMap, colorImagesMap, productAttrGroups, basePrice, baseSale, firstVariant, isSheinProduct, productId }) {
    return {
        images, variantsMap, variantAttrMap, colorImagesMap, productAttrGroups,
        baseImages: images,
        activeIndex: 0,
        lightboxOpen: false,
        sizeGuideOpen: false,
        imgLoading: false,
        selectedVariant: firstVariant,
        selectedVariantLabel: '',
        selectedAttrs: {},
        selectedAttrLabels: {},
        qty: 1,
        currentPrice:    baseSale ?? basePrice,
        currentOldPrice: baseSale ? basePrice : null,
        validationMessage: '',
        isSheinProduct: isSheinProduct || false,
        productId: productId || null,
        liveLoading: false,
        liveError: '',
        liveColors: [],
        liveColorImages: [],
        liveSizes: [],
        liveSelectedColorIdx: null,
        liveSelectedSizeIdx: null,
        liveSelectedColor: '',
        liveSelectedSize: '',
        liveExtraImages: [],

        get displayPrice() {
            return new Intl.NumberFormat('ar-EG').format(Math.round(this.currentPrice));
        },
        get displayOldPrice() {
            return this.currentOldPrice
                ? new Intl.NumberFormat('ar-EG').format(Math.round(this.currentOldPrice))
                : null;
        },

        selectAttribute(attrId, valueId, label) {
            this.selectedAttrs[attrId] = valueId;
            this.selectedAttrLabels[attrId] = label;
            this.refreshImagesForSelectedColor();
            this.pruneInvalidSelections();
            this.findVariantByAttrs();
            this.validationMessage = '';
        },

        refreshImagesForSelectedColor() {
            const colorGroup = this.getColorGroup();
            if (!colorGroup) {
                this.images = [...this.baseImages];
                this.activeIndex = 0;
                return;
            }

            const colorValueId = this.selectedAttrs[colorGroup.id];
            const gallery = colorValueId ? (this.colorImagesMap[colorValueId] || this.colorImagesMap[String(colorValueId)]) : null;

            if (gallery && gallery.length) {
                this.images = gallery;
                this.activeIndex = 0;
                return;
            }

            this.images = [...this.baseImages];
            this.activeIndex = 0;
        },

        isVariantProduct() {
            return Array.isArray(this.productAttrGroups) && this.productAttrGroups.length > 0;
        },

        hasSelectedByType(type) {
            const group = (this.productAttrGroups || []).find(g => String(g.type || '').toLowerCase() === type);
            if (!group) return true;
            return !!this.selectedAttrs[group.id];
        },

        getColorGroup() {
            return (this.productAttrGroups || []).find(g => String(g.type || '').toLowerCase() === 'color') || null;
        },

        getSecondaryGroup() {
            const colorGroup = this.getColorGroup();
            return (this.productAttrGroups || []).find(g => !colorGroup || Number(g.id) !== Number(colorGroup.id)) || null;
        },

        async handleAddToCart(event) {
            if (!this.isVariantProduct()) {
                // For SHEIN live products, add color/size as hidden inputs
                if (this.isSheinProduct && this.liveColors.length > 0 && this.liveSelectedColorIdx === null) {
                    this.validationMessage = 'برجاء اختيار اللون';
                    return;
                }
                if (this.isSheinProduct && this.liveSizes.length > 0 && this.liveSelectedSizeIdx === null) {
                    this.validationMessage = 'برجاء اختيار المقاس';
                    return;
                }

                // Add hidden inputs for live color/size
                const form = event.target;
                if (this.liveSelectedColor) {
                    this.addOrUpdateHiddenInput(form, 'selected_color', this.liveSelectedColor);
                }
                if (this.liveSelectedSize) {
                    this.addOrUpdateHiddenInput(form, 'selected_size', this.liveSelectedSize);
                }

                await this.submitCartAjax(form);
                return;
            }

            const colorGroup = this.getColorGroup();
            const secondaryGroup = this.getSecondaryGroup();

            const hasColor = colorGroup ? !!this.selectedAttrs[colorGroup.id] : true;
            const hasSize = secondaryGroup ? !!this.selectedAttrs[secondaryGroup.id] : true;

            if (!hasColor || !hasSize || !this.selectedVariant) {
                this.validationMessage = 'برجاء اختيار اللون ثم المقاس';
                return;
            }

            this.validationMessage = '';
            await this.submitCartAjax(event.target);
        },

        async submitCartAjax(form) {
            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content, 'X-Requested-With': 'XMLHttpRequest'},
                    body: formData
                });
                const data = await res.json();
                document.dispatchEvent(new CustomEvent('cart-updated'));
                if (data.message) {
                    this.$dispatch('toast', { message: data.message });
                }
            } catch (e) {
                form.submit();
            }
        },

        async toggleWishlist(event) {
            event.preventDefault();
            const btn = event.currentTarget;
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('product_id', '{{ $product->id }}');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                const res = await fetch('{{ route('wishlist.toggle') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const data = await res.json();
                if (data.success) {
                    if (data.action === 'added') {
                        btn.classList.remove('border-gray-200', 'bg-white', 'text-gray-400');
                        btn.classList.add('border-red-300', 'bg-red-50', 'text-red-500');
                    } else {
                        btn.classList.remove('border-red-300', 'bg-red-50', 'text-red-500');
                        btn.classList.add('border-gray-200', 'bg-white', 'text-gray-400');
                    }

                    // Update badge counts
                    const desktopBadge = document.getElementById('wishlist-badge-desktop');
                    const mobileBadge = document.getElementById('wishlist-badge-mobile');
                    if (desktopBadge) desktopBadge.textContent = data.count;
                    if (mobileBadge) {
                        mobileBadge.textContent = data.count;
                        mobileBadge.style.display = data.count > 0 ? 'flex' : 'none';
                    }
                }
            } catch (error) {
                console.error('Wishlist error:', error);
            } finally {
                btn.disabled = false;
            }
        },

        isVariantAvailable(vId) {
            const v = this.variantsMap[vId];
            if (!v) return false;
            const stock = Number(v.stock ?? 0);
            return stock > 0 && String(v.stock_status || '') !== 'out_of_stock';
        },

        isValueAvailable(attrId, valueId) {
            const colorGroup = this.getColorGroup();
            const secondaryGroup = this.getSecondaryGroup();
            const isColorAttr = colorGroup && String(attrId) === String(colorGroup.id);

            for (const [vId, vAttrs] of Object.entries(this.variantAttrMap)) {
                if (!vAttrs || !this.isVariantAvailable(vId)) continue;
                if (String(vAttrs[attrId]) !== String(valueId)) continue;

                let compatible = true;
                for (const [selAttrId, selValueId] of Object.entries(this.selectedAttrs)) {
                    if (String(selAttrId) === String(attrId)) continue;

                    // When checking color availability, ignore size selection
                    if (isColorAttr && secondaryGroup && String(selAttrId) === String(secondaryGroup.id)) {
                        continue;
                    }

                    if (String(vAttrs[selAttrId]) !== String(selValueId)) {
                        compatible = false;
                        break;
                    }
                }

                if (compatible) return true;
            }
            return false;
        },

        pruneInvalidSelections() {
            for (const [attrId, valueId] of Object.entries(this.selectedAttrs)) {
                if (!this.isValueAvailable(attrId, valueId)) {
                    delete this.selectedAttrs[attrId];
                    delete this.selectedAttrLabels[attrId];
                }
            }
        },

        findVariantByAttrs() {
            const sel = this.selectedAttrs;
            const attrIds = Object.keys(sel);
            if (attrIds.length === 0) return;
            for (const [vId, vAttrs] of Object.entries(this.variantAttrMap)) {
                if (!vAttrs || !this.isVariantAvailable(vId)) continue;
                let match = true;
                for (const attrId of attrIds) {
                    if (String(vAttrs[attrId]) !== String(sel[attrId])) {
                        match = false;
                        break;
                    }
                }
                if (match) {
                    this.selectVariant(parseInt(vId));
                    return;
                }
            }
            this.selectVariant(null);
        },

        selectVariant(id) {
            this.selectedVariant = id;
            if (id && this.variantsMap[id]) {
                const v = this.variantsMap[id];
                this.currentPrice    = v.sale_price ?? v.price;
                this.currentOldPrice = v.sale_price ? v.price : null;
                const labels = Object.values(this.selectedAttrLabels).filter(Boolean);
                this.selectedVariantLabel = labels.join(' / ');

                // Fallback to variant image only when selected color has no dedicated gallery.
                const colorGroup = this.getColorGroup();
                const selectedColorId = colorGroup ? this.selectedAttrs[colorGroup.id] : null;
                const hasColorGallery = selectedColorId
                    && (this.colorImagesMap[selectedColorId] || this.colorImagesMap[String(selectedColorId)]);

                if (!hasColorGallery && v.image) {
                    // Add variant image to images array if not already there
                    const variantImgIndex = this.images.findIndex(img => img.url === v.image);
                    if (variantImgIndex === -1) {
                        this.images.unshift({ url: v.image, thumb: v.image, alt: this.selectedVariantLabel || 'Variant' });
                        this.activeIndex = 0;
                    } else {
                        this.activeIndex = variantImgIndex;
                    }
                }
            } else {
                this.currentPrice    = baseSale ?? basePrice;
                this.currentOldPrice = baseSale ? basePrice : null;
                this.selectedVariantLabel = '';
            }
        },

        goToImage(index) {
            if (index === this.activeIndex) return;
            this.imgLoading = true;
            this.activeIndex = index;
        },
        prevImage() { this.goToImage((this.activeIndex - 1 + this.images.length) % this.images.length); },
        nextImage() { this.goToImage((this.activeIndex + 1) % this.images.length); },

        handleBuyNow(event) {
            // validate first
            const colorGroup = this.getColorGroup();
            const secondaryGroup = this.getSecondaryGroup();
            const hasColor = colorGroup ? !!this.selectedAttrs[colorGroup.id] : true;
            const hasSize  = secondaryGroup ? !!this.selectedAttrs[secondaryGroup.id] : true;

            if (this.isVariantProduct() && (!hasColor || !hasSize || !this.selectedVariant)) {
                this.validationMessage = 'برجاء اختيار اللون ثم المقاس أولاً';
                return;
            }
            this.validationMessage = '';

            // Submit the form then redirect to checkout
            const form = this.$el.querySelector('form.flex.flex-col');
            if (!form) return;

            // Add hidden redirect field
            let redirectInput = form.querySelector('input[name="buy_now"]');
            if (!redirectInput) {
                redirectInput = document.createElement('input');
                redirectInput.type = 'hidden';
                redirectInput.name = 'buy_now';
                form.appendChild(redirectInput);
            }
            redirectInput.value = '1';

            // Override action to add item then redirect
            const originalAction = form.action;
            form.addEventListener('submit', () => {
                setTimeout(() => { window.location.href = '{{ route("checkout.index") }}'; }, 400);
            }, { once: true });
            form.requestSubmit ? form.requestSubmit() : form.submit();
        },

        init() {
            this.baseImages = Array.isArray(this.images) ? [...this.images] : [];

            // Touch swipe
            this.$nextTick(() => {
                const el = this.$el.querySelector('.aspect-\\[4\\/5\\]');
                if (!el) return;
                let sx = 0;
                el.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
                el.addEventListener('touchend', e => {
                    const dx = e.changedTouches[0].clientX - sx;
                    if (Math.abs(dx) > 40) dx > 0 ? this.prevImage() : this.nextImage();
                }, { passive: true });
            });

            // Load live details for SHEIN products without stored variants
            if (this.isSheinProduct && this.productId && !this.isVariantProduct()) {
                this.loadLiveDetails();
            }
        },

        async loadLiveDetails() {
            this.liveLoading = true;
            this.liveError = '';
            try {
                const res = await fetch(`/api/shein-live/${this.productId}`);
                if (!res.ok) {
                    const errData = await res.json().catch(() => ({}));
                    throw new Error(errData.error || 'فشل تحميل التفاصيل');
                }
                const data = await res.json();
                const live = data.live || {};

                // Populate colors
                if (Array.isArray(live.colors)) {
                    this.liveColors = live.colors;
                    this.liveColorImages = live.color_images || [];
                }

                // Populate sizes
                if (Array.isArray(live.sizes)) {
                    this.liveSizes = live.sizes;
                }

                // Add extra images to gallery
                if (Array.isArray(live.images) && live.images.length > 0) {
                    const existingUrls = this.baseImages.map(img => img.url);
                    const newImages = live.images
                        .filter(url => url && !existingUrls.includes(url))
                        .map(url => ({ url, thumb: url, alt: 'Product image' }));
                    if (newImages.length > 0) {
                        this.liveExtraImages = newImages;
                        this.images = [...this.baseImages, ...newImages];
                    }
                }

                // Auto-select first color and size
                if (this.liveColors.length > 0) {
                    this.selectLiveColor(0);
                }
                if (this.liveSizes.length > 0 && this.liveSizes.length === 1) {
                    this.selectLiveSize(0);
                }
            } catch (error) {
                console.error('Live details error:', error);
                this.liveError = 'تعذر تحميل الألوان والمقاسات من SHEIN حالياً. يمكنك إضافة المنتج للسلة مباشرة.';
            } finally {
                this.liveLoading = false;
            }
        },

        selectLiveColor(idx) {
            this.liveSelectedColorIdx = idx;
            this.liveSelectedColor = this.liveColors[idx] || '';
            this.validationMessage = '';
        },

        selectLiveSize(idx) {
            this.liveSelectedSizeIdx = idx;
            this.liveSelectedSize = this.liveSizes[idx] || '';
            this.validationMessage = '';
        },

        addOrUpdateHiddenInput(form, name, value) {
            let input = form.querySelector(`input[name="${name}"]`);
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                form.appendChild(input);
            }
            input.value = value;
        },
    };
}
</script>
@endpush

@push("scripts")
<script type="application/ld+json">
{
    "@context": "https://schema.org/",
    "@type": "Product",
    "name": "{{ localized($product, 'name') }}",
    "image": "{{ $product->primaryImage ? asset("storage/" . $product->primaryImage->image_path) : asset("storage/banners/hero_banner.png") }}",
    "description": "{{ preg_replace("/[\r\n]+/", " ", strip_tags(localized($product, 'short_description') ?? localized($product, 'description') ?? "")) }}",
    "sku": "{{ $product->sku }}",
    "brand": { "@type": "Brand", "name": "{{ localized($product->brand, 'name') ?? "Style Masr" }}" },
    "offers": {
        "@type": "Offer",
        "url": "{{ url()->current() }}",
        "priceCurrency": "EGP",
        "price": "{{ $product->final_price }}",
        "availability": "{{ $product->stock_status === "in_stock" ? "https://schema.org/InStock" : "https://schema.org/OutOfStock" }}"
    },
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "{{ $product->rating ?? 0 }}",
        "reviewCount": "{{ $product->reviews_count ?? 0 }}"
    }
}
</script>
@endpush