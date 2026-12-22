@extends('layouts.frontend')

@section('title', localized($product, 'meta_title') ?? localized($product, 'name') . ' - Style Masr')

@push('styles')
<style>
.thumb-btn        { transition: border-color .2s, box-shadow .2s; }
.thumb-btn.active { border-color: #111; box-shadow: none; }
.main-img         { transition: opacity .3s ease; }
.main-img.loading { opacity: 0; }
.chip             { transition: all .15s; }
.chip.selected    { background:#111; color:#fff; border-color:#111; }
.chip:not(.selected):hover { border-color:#111; }
.chip.out-of-stock { opacity:.4; cursor:not-allowed; text-decoration:line-through; }
@media(min-width:1024px){ .product-sticky { position:sticky; top:92px; } }
.thin-scroll::-webkit-scrollbar       { width:4px; height:4px; }
.thin-scroll::-webkit-scrollbar-track { background:#f1f1f1; }
.thin-scroll::-webkit-scrollbar-thumb { background:#ccc; border-radius:4px; }
.tab-btn { position:relative; }
.tab-btn.active::after { content:''; position:absolute; bottom:-1px; right:0; left:0; height:3px; background:#111; }
.star-filled { color:#F5A300; }
.star-empty  { color:#d1d5db; }
</style>
@endpush

@section('content')

{{-- BREADCRUMB --}}
@php
    $isAr = app()->getLocale() === 'ar';
    $L = fn ($arr, $key) => $isAr ? ($arr[$key . '_ar'] ?? '') : (($arr[$key . '_en'] ?? null) ?: ($arr[$key . '_ar'] ?? ''));
    $curPre = $isAr ? '' : 'EGP ';
    $curPost = $isAr ? ' ج.م' : '';
@endphp
<div class="container-lux pt-4 hidden md:block">
    <nav class="flex items-center gap-2 text-sm text-muted min-w-0" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-ink transition">{{ __('messages.ui.home') }}</a>
        <span class="text-muted-300">/</span>
        @if($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-ink transition">{{ localized($product->category, 'name') }}</a>
            <span class="text-muted-300">/</span>
        @endif
        <span class="text-ink truncate min-w-0">{{ localized($product, 'name') }}</span>
    </nav>
</div>

<div class="min-h-screen">
<div class="container-lux pt-0 md:pt-4 pb-6 lg:pb-10">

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
    isImported: @js(str_starts_with($product->sku, 'SHEIN-')),
    productId: {{ $product->id }},
    productSlug: @js($product->slug),
    priceRange:  @js($priceRange ?? null),
})">

{{-- 2-column grid --}}
<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] gap-4 lg:gap-10 items-start">

    {{-- ====== GALLERY ====== --}}
    <div class="flex flex-col gap-3">

        {{-- Main image container --}}
        <div class="relative group bg-ivory-100 overflow-hidden aspect-[3/4] lg:aspect-auto lg:h-[min(760px,calc(100vh-190px))] cursor-zoom-in -mx-3 sm:mx-0 sm:rounded-sm"
             @click="lightboxOpen = true">

            {{-- Badges --}}
            <div class="absolute top-4 start-4 z-10 flex flex-col items-start gap-2 pointer-events-none">
                @if($product->discount_percentage)
                <span class="badge-sale">{{ __('messages.ui.discount_off', ['percent' => (int) $product->discount_percentage]) }}</span>
                @endif
                @if($product->is_new && $product->created_at?->gt(now()->subDays(30)))
                <span class="badge-new">{{ __('messages.ui.new_badge') }}</span>
                @endif
            </div>


            {{-- Image --}}
            @if($firstImg)
            <img :src="images[activeIndex]?.url ?? '{{ $firstImg }}'"
                 :alt="images[activeIndex]?.alt ?? '{{ addslashes(localized($product, 'name')) }}'"
                 class="w-full h-full object-cover object-center main-img"
                 :class="{ loading: imgLoading }"
                 @load="imgLoading = false"
                 loading="eager" decoding="async">
            @else
            <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                <i class="fas fa-camera text-5xl mb-3"></i>
                <span class="text-sm">{{ __('messages.ui.no_image') }}</span>
            </div>
            @endif

            {{-- Nav arrows --}}
            <template x-if="images.length > 1">
                <div>
                    <button type="button" @click.stop="prevImage()"
                            class="absolute end-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 hover:bg-white flex items-center justify-center text-ink transition md:opacity-0 group-hover:opacity-100" aria-label="Previous">
                        <i class="fas fa-chevron-right text-xs rtl:rotate-180 ltr:rotate-180"></i>
                    </button>
                    <button type="button" @click.stop="nextImage()"
                            class="absolute start-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 hover:bg-white flex items-center justify-center text-ink transition md:opacity-0 group-hover:opacity-100" aria-label="Next">
                        <i class="fas fa-chevron-left text-xs rtl:rotate-180 ltr:rotate-180"></i>
                    </button>
                    {{-- Dots --}}
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5">
                        <template x-for="(img, i) in images" :key="i">
                            <button type="button" @click.stop="goToImage(i)"
                                    :class="activeIndex === i ? 'bg-ink w-6' : 'bg-ink/25 w-3'"
                                    class="h-[2px] transition-all duration-300"></button>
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
                    class="thumb-btn flex-shrink-0 w-16 h-20 lg:w-[72px] lg:h-[96px] rounded-[6px] overflow-hidden border-2 border-transparent focus:outline-none">
                <img src="{{ $img['thumb'] }}" alt="{{ $img['alt'] }}" loading="lazy"
                     class="w-full h-full object-cover">
            </button>
            @endforeach
        </div>
        @endif

    </div>
    {{-- /gallery --}}


    {{-- ====== DETAILS ====== --}}
    <div class="product-sticky flex flex-col gap-5">

        {{-- Header Area --}}
        <div class="flex flex-col gap-3">
            @if($product->brand)
            <a href="{{ route('products.index', ['brand' => $product->brand->slug]) }}" class="text-sm font-bold underline underline-offset-4 w-fit">
                {{ localized($product->brand, 'name') }}
            </a>
            @endif

            <h1 class="text-lg lg:text-[22px] font-bold leading-relaxed">{{ localized($product, 'name') }}</h1>

            <div class="flex flex-wrap items-center gap-y-2 gap-x-4 mt-1 text-sm">
                @if($product->rating > 0 && ($product->reviews_count ?? 0) > 0)
                <div class="flex items-center gap-1.5 border-e border-line pe-4">
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star text-[11px] {{ $i <= round($product->rating) ? 'star-filled' : 'star-empty' }}"></i>
                        @endfor
                    </div>
                    <span class="text-gray-500 text-xs font-semibold">({{ $product->reviews_count ?? $product->approvedReviews?->count() ?? 0 }})</span>
                </div>
                @endif
                @if($product->sku && !str_starts_with($product->sku, 'SHEIN-'))
                <span class="text-muted text-xs border-e border-line pe-4">{{ __('messages.ui.sku') }}: <span class="text-ink" dir="ltr">{{ $product->sku }}</span></span>
                @endif
                <div class="flex items-center gap-2 text-xs font-medium"
                     :class="(isImported && liveStock !== null)
                        ? (liveStock ? 'text-emerald-600' : 'text-red-500')
                        : ({{ ($product->stock_quantity ?? 0) > 0 ? 'true' : 'false' }} ? 'text-emerald-600' : 'text-red-500')">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="hidden"
                              :class="(isImported && liveStock !== null)
                                ? (liveStock ? 'bg-emerald-400' : 'bg-red-400')
                                : ({{ ($product->stock_quantity ?? 0) > 0 ? 'true' : 'false' }} ? 'bg-emerald-400' : 'bg-red-400')"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5"
                              :class="(isImported && liveStock !== null)
                                ? (liveStock ? 'bg-emerald-500' : 'bg-red-500')
                                : ({{ ($product->stock_quantity ?? 0) > 0 ? 'true' : 'false' }} ? 'bg-emerald-500' : 'bg-red-500')"></span>
                    </span>
                    <template x-if="isImported && liveStockLoading && liveStock === null">
                        <span>{{ __('messages.ui.checking_stock') }}</span>
                    </template>
                    <template x-if="isImported && !liveStockLoading && liveStock !== null">
                        <span x-text="liveStock ? @js(__('messages.ui.available')) : @js(__('messages.ui.unavailable'))"></span>
                    </template>
                    <template x-if="!isImported || liveStock === null">
                        <span>{{ ($product->stock_quantity ?? 0) > 0 ? __('messages.product.in_stock') : __('messages.product.out_of_stock') }}</span>
                    </template>
                </div>
            </div>
        </div>

        {{-- Price & Desc --}}
        <div class="flex flex-col gap-3 pb-5 border-b border-line">
            <div class="flex items-baseline flex-wrap gap-x-3">
                <span class="text-[28px] lg:text-[32px] leading-tight font-extrabold tabular-nums" :class="displayOldPrice ? 'text-sale' : 'text-ink'" x-text="@js($curPre) + displayPrice + @js($curPost)">
                    @if($priceRange && $priceRange['min'] != $priceRange['max'])
                        {{ money($priceRange['min']) }} – {{ money($priceRange['max']) }}
                    @else
                        {{ money($product->sale_price ?? $product->price) }}
                    @endif
                </span>
                <template x-if="displayOldPrice">
                    <span class="text-base text-muted-300 line-through tabular-nums" x-text="@js($curPre) + displayOldPrice + @js($curPost)"></span>
                </template>
                @if($product->discount_percentage && !$product->variants->count())
                <span class="badge-sale">{{ __('messages.ui.discount_off', ['percent' => (int) $product->discount_percentage]) }}</span>
                @endif
            </div>

            @if(localized($product, 'short_description'))
            <p class="text-muted text-[15px] leading-7">{{ localized($product, 'short_description') }}</p>
            @endif
        </div>

        {{-- FORM --}}
        <form id="product-form" action="{{ route('cart.add') }}" method="POST" class="flex flex-col gap-5 scroll-mt-32" @submit.prevent="handleAddToCart($event)" data-alpine-form>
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
                    <div class="flex items-center justify-between mb-3 text-sm">
                        <p class="font-medium text-ink">
                            {{ $L($group, 'name') }}<span class="font-normal text-muted ms-1" x-text="selectedAttrLabels[{{ $group['id'] }}] ? ': ' + selectedAttrLabels[{{ $group['id'] }}] : ''"></span>
                        </p>
                        @if($group['type'] !== 'color' && (str_contains(strtolower($group['name_ar'] ?? ''), 'مقاس') || str_contains(strtolower($group['name_en'] ?? ''), 'size')))
                        <a href="#" @click.prevent="sizeGuideOpen = true" class="text-xs text-muted underline underline-offset-4 hover:text-ink">{{ __('messages.ui.size_guide') }}</a>
                        @endif
                    </div>
                    @if($group['type'] === 'color')
                    {{-- Color circles --}}
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($group['values'] as $valId => $val)
                        @if(!empty($val['color_code']))
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, @js($L($val, 'value')))"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }}
                                        ? 'ring-1 ring-offset-[3px] ring-ink'
                                        : 'ring-1 ring-offset-0 ring-black/10 hover:ring-ink/40',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-30 cursor-not-allowed line-through' : ''
                                ]"
                                class="w-10 h-10 rounded-full transition-all duration-200 focus:outline-none flex-shrink-0"
                                style="background: {{ $val['color_code'] }}"
                                title="{{ $L($val, 'value') }}" aria-label="{{ $L($val, 'value') }}">
                        </button>
                        @else
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, @js($L($val, 'value')))"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }} ? 'selected' : '',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-40 cursor-not-allowed' : ''
                                ]"
                                class="chip min-w-[54px] min-h-[44px] justify-center px-4 py-2 text-[15px] focus:outline-none">
                            {{ $L($val, 'value') }}
                        </button>
                        @endif
                        @endforeach
                    </div>
                    @else
                    {{-- Size / other chips --}}
                    <div class="flex flex-wrap gap-2">
                        @foreach($group['values'] as $valId => $val)
                        <button type="button"
                                @click="selectAttribute({{ $group['id'] }}, {{ $valId }}, @js($L($val, 'value')))"
                                x-show="isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :disabled="!isValueAvailable({{ $group['id'] }}, {{ $valId }})"
                                :class="[
                                    selectedAttrs[{{ $group['id'] }}] === {{ $valId }} ? 'selected' : '',
                                    !isValueAvailable({{ $group['id'] }}, {{ $valId }}) ? 'opacity-40 cursor-not-allowed line-through' : ''
                                ]"
                                class="chip min-w-[54px] min-h-[44px] justify-center px-4 py-2 text-[15px] focus:outline-none">
                            {{ $L($val, 'value') }}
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
                        <i class="fas fa-spinner fa-spin text-muted"></i>
                        <span>{{ __('messages.ui.loading_options') }}</span>
                    </div>
                    <div class="flex gap-2 animate-pulse">
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                        <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                    </div>
                </div>

                {{-- Error state --}}
                <div x-show="liveError && !liveLoading" class="text-sm text-muted-300 bg-gray-50 rounded-xl p-3">
                    <i class="fas fa-info-circle me-1"></i>
                    <span x-text="liveError"></span>
                </div>

                {{-- Live colors --}}
                <div x-show="!liveLoading && liveColors.length > 0">
                    <p class="text-sm font-medium text-ink mb-3">
                        {{ __('messages.ui.color') }}<span class="font-normal text-muted ms-1" x-text="liveSelectedColor ? ': ' + liveSelectedColor : ''"></span>
                    </p>
                    <div class="flex flex-wrap gap-2.5">
                        <template x-for="(color, idx) in liveColors" :key="idx">
                            <button type="button"
                                    @click="selectLiveColor(idx)"
                                    :class="liveSelectedColorIdx === idx ? 'ring-1 ring-offset-[3px] ring-ink' : 'ring-1 ring-black/10 hover:ring-ink/40'"
                                    class="w-11 h-11 rounded-full transition-all duration-200 focus:outline-none flex-shrink-0 overflow-hidden"
                                    :title="color">
                                <img x-show="liveColorImages[idx]" :src="liveColorImages[idx]" class="w-full h-full object-cover" :alt="color">
                                <div x-show="!liveColorImages[idx]" class="w-full h-full bg-gray-200 flex items-center justify-center text-[8px] font-bold text-gray-600" x-text="color.substring(0,2)"></div>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Live sizes --}}
                <div x-show="!liveLoading && liveSizes.length > 0">
                    <div class="flex items-center justify-between mb-3 text-sm">
                        <p class="font-medium text-ink">{{ __('messages.ui.size') }}<span class="font-normal text-muted ms-1" x-text="liveSelectedSize ? ': ' + liveSelectedSize : ''"></span></p>
                        <a href="#" @click.prevent="sizeGuideOpen = true" class="text-xs text-muted underline underline-offset-4 hover:text-ink">{{ __('messages.ui.size_guide') }}</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(size, idx) in liveSizes" :key="idx">
                            <button type="button"
                                    @click="selectLiveSize(idx)"
                                    :disabled="size && size.available === false"
                                    :class="[
                                        liveSelectedSizeIdx === idx ? 'selected' : '',
                                        (size && size.available === false) ? 'opacity-40 line-through cursor-not-allowed bg-gray-100' : ''
                                    ]"
                                    class="chip min-w-[54px] min-h-[44px] justify-center px-4 py-2 text-[15px] focus:outline-none">
                                <span x-text="typeof size === 'object' ? size.name : size"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
            @endif

            <p x-show="validationMessage" x-text="validationMessage" class="text-sm text-sale"></p>

{{-- Quantity, add to bag, wishlist, buy now --}}
            <div class="flex flex-col gap-2.5">
                <p x-show="qty > 1" x-cloak class="flex items-center justify-between text-sm text-muted">
                    <span>{{ __('messages.ui.total_for_qty') }}</span>
                    <span class="font-extrabold text-ink tabular-nums" x-text="@js($curPre) + totalPrice + @js($curPost)"></span>
                </p>

                <div class="flex items-stretch gap-2.5 h-14">
                    <div class="qty-stepper" role="group" aria-label="{{ __('messages.ui.quantity') }}">
                        <button type="button" @click="qty = Math.max(1, qty - 1)" :disabled="qty <= 1"
                                aria-label="{{ __('messages.ui.qty_decrease') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M5 12h14"/></svg>
                        </button>
                        <output class="w-8 text-center text-base font-bold text-ink tabular-nums select-none" x-text="qty" aria-live="polite">1</output>
                        <button type="button" @click="qty = Math.min(maxQty, qty + 1)" :disabled="qty >= maxQty"
                                aria-label="{{ __('messages.ui.qty_increase') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                        </button>
                    </div>

                    <button type="submit" class="btn-cart btn-primary flex-1 min-w-0 !px-3 text-base" :disabled="adding" :aria-busy="adding">
                        <svg x-show="!adding" class="hidden min-[380px]:block w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5l-1 12H6.25l-1-12zM9 8.25V7a3 3 0 016 0v1.25"/></svg>
                        <svg x-show="adding" x-cloak class="w-5 h-5 shrink-0 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span class="truncate">{{ __('messages.ui.add_to_bag') }}</span>
                    </button>

                    @auth
                    <button type="button" @click="toggleWishlist($event)" aria-label="{{ __('messages.ui.wishlist') }}" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}"
                            class="w-14 shrink-0 rounded-[6px] border flex items-center justify-center transition
                                   {{ $inWishlist ? 'border-ink text-red-500' : 'border-line-strong text-ink hover:border-ink' }}">
                        <i class="{{ $inWishlist ? 'fas' : 'far' }} fa-heart text-xl"></i>
                    </button>
                    @else
                    <button type="button" onclick="toggleWishlistAjax('{{ $product->id }}', this)" aria-label="{{ __('messages.ui.wishlist') }}"
                            class="w-14 shrink-0 rounded-[6px] border border-line-strong flex items-center justify-center text-ink hover:border-ink transition">
                        <i class="far fa-heart text-xl"></i>
                    </button>
                    @endauth
                </div>

                <button type="button" @click="handleBuyNow($event)" class="btn-outline w-full h-14 text-base" :disabled="buying" :aria-busy="buying">
                    <svg x-show="buying" x-cloak class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".25" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <span>{{ __('messages.ui.buy_now') }}</span>
                </button>
            </div>
        </form>

        {{-- Trust badges --}}
        <ul class="bg-ivory rounded-sm px-4 py-1.5 text-[15px]">
            @if(app(\App\Services\Payment\PaymentService::class)->isAvailable('cod'))
            <li class="flex items-center gap-3 py-2.5"><i class="fas fa-money-bill-wave w-5 text-center text-sm"></i>{{ __('messages.ui.cod') }}</li>
            @endif
            <li class="flex items-center gap-3 py-2.5"><i class="fas fa-truck-fast w-5 text-center text-sm"></i>{{ __('messages.ui.ship_free_over', ['amount' => money(\App\Models\Setting::get('free_shipping_threshold', 500))]) }}</li>
            <li class="flex items-center gap-3 py-2.5"><i class="fas fa-rotate-left w-5 text-center text-sm"></i>{{ __('messages.ui.returns_14') }}</li>
        </ul>

        {{-- Share --}}
        <div class="flex items-center gap-2 text-sm text-muted">
            <span>{{ __('messages.product.share') }}:</span>
            <a href="https://wa.me/?text={{ urlencode(localized($product, 'name') . ' - ' . url()->current()) }}"
               target="_blank" rel="noopener"
               class="w-11 h-11 rounded-full border border-line-strong text-ink flex items-center justify-center hover:border-ink transition" aria-label="WhatsApp">
                <i class="fab fa-whatsapp text-sm"></i>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
               target="_blank" rel="noopener"
               class="w-11 h-11 rounded-full border border-line-strong text-ink flex items-center justify-center hover:border-ink transition" aria-label="Facebook">
                <i class="fab fa-facebook-f text-xs"></i>
            </a>
        </div>

    </div>
    {{-- /details --}}

</div>
{{-- /2-col grid --}}


{{-- ====== TABS ====== --}}
<div class="mt-8 lg:mt-12"
     x-data="{ activeTab: 'desc' }">

    <div class="flex lg:justify-center gap-2 border-b border-line overflow-x-auto thin-scroll">
        <button type="button" @click="activeTab = 'desc'"
                :class="activeTab === 'desc' ? 'active text-ink' : 'text-muted hover:text-ink'"
                class="tab-btn whitespace-nowrap px-4 lg:px-6 py-3.5 text-base font-bold transition">{{ __('messages.product.description') }}</button>
        @if($product->attributes && $product->attributes->count())
        <button type="button" @click="activeTab = 'specs'"
                :class="activeTab === 'specs' ? 'active text-ink' : 'text-muted hover:text-ink'"
                class="tab-btn whitespace-nowrap px-4 lg:px-6 py-3.5 text-base font-bold transition">{{ __('messages.product.specifications') }}</button>
        @endif
        <button type="button" @click="activeTab = 'reviews'"
                :class="activeTab === 'reviews' ? 'active text-ink' : 'text-muted hover:text-ink'"
                class="tab-btn whitespace-nowrap px-4 lg:px-6 py-3.5 text-base font-bold transition">
            {{ __('messages.product.reviews') }}
            @if(($product->approvedReviews?->count() ?? 0) > 0)
            <span class="ms-1 text-muted">{{ $product->approvedReviews->count() }}</span>
            @endif
        </button>
    </div>

    <div x-show="activeTab === 'desc'" class="max-w-3xl mx-auto py-6 text-[15px] leading-8">
        @if(localized($product, 'description'))
            {!! nl2br(e(localized($product, 'description'))) !!}
        @else
            <p class="text-muted-300">{{ __('messages.product.no_description') }}</p>
        @endif
    </div>

    @if($product->attributes && $product->attributes->count())
    <div x-show="activeTab === 'specs'" x-cloak class="max-w-3xl mx-auto py-6">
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

    <div x-show="activeTab === 'reviews'" x-cloak class="max-w-3xl mx-auto py-6">
        @if($product->approvedReviews && $product->approvedReviews->count())
        <div class="flex flex-col gap-5">
            @foreach($product->approvedReviews->take(5) as $review)
            <div class="flex gap-4 pb-5 border-b border-gray-50 last:border-0 last:pb-0">
                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold flex-shrink-0 text-sm">
                    {{ mb_substr($review->user?->name ?? 'م', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="font-semibold text-gray-800 text-sm">{{ $review->user?->name ?? __('messages.ui.customer') }}</span>
                        <div class="flex gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-[10px] {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}"></i>
                            @endfor
                        </div>
                        <span class="text-xs text-muted-300 me-auto">{{ $review->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ localized($review, 'comment') ?? '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-muted-300">
            <i class="far fa-comment-dots text-4xl mb-3 block"></i>
            <p class="text-sm">{{ __('messages.product.no_reviews') }}</p>
        </div>
        @endif
    </div>
</div>

{{-- ====== YOU MAY ALSO LIKE ====== --}}
@if($relatedProducts && $relatedProducts->isNotEmpty())
<section class="mt-8 lg:mt-12 bg-ivory -mx-3 sm:mx-0 sm:rounded-sm p-2 sm:p-4 lg:p-5">
    <div class="section-header">
        <h2 class="section-title">{{ __('messages.ui.you_may_like') }}</h2>
        @if($product->category)
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="section-link">{{ __('messages.ui.view_all') }}</a>
        @endif
    </div>
    <div class="market-grid md:grid-cols-4">
        @foreach($relatedProducts->take(4) as $rp)
            @include('partials.product-card', ['product' => $rp])
        @endforeach
    </div>
</section>
@endif

    @include("partials.review-form")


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
         class="max-w-4xl max-h-[90vh] w-full object-contain select-none px-4" @click.stop>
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

{{-- ====== SIZE GUIDE MODAL (inside productPage scope) ====== --}}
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
        <div class="bg-white shadow-2xl w-full max-w-lg rounded-sm max-h-[85vh] overflow-y-auto thin-scroll" @click.stop>
            <div class="flex items-center justify-between p-5 border-b border-gray-100 sticky top-0 bg-white z-10">
                <h3 class="text-xl font-extrabold">{{ __('messages.ui.size_guide') }}</h3>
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
                                <th class="border border-gray-200 px-3 py-2.5 text-start font-semibold text-gray-700">{{ __('messages.product.size') }}</th>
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
                            <tr class="hover:bg-ivory transition">
                                <td class="border border-gray-200 px-3 py-2.5 font-bold text-start text-gray-800">{{ $sz }}</td>
                                <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $ch }}</td>
                                <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $wa }}</td>
                                <td class="border border-gray-200 px-3 py-2.5 text-gray-600">{{ $hi }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-muted mt-3">* {{ __('messages.ui.sizes_approx') }}</p>
            </div>
        </div>
    </div>
</div>
</div>
</div>


{{-- ====== STICKY MOBILE BAR (sits above the tab bar) ====== --}}
<div x-data="{ visible: false }"
     @scroll.window.passive="visible = window.scrollY > 600"
     x-show="visible" x-cloak
     x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
     x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full opacity-0"
     class="fixed inset-x-0 bottom-[calc(56px+var(--safe-area-bottom))] z-30 lg:hidden bg-white border-t border-line">
    <div class="flex items-center gap-3 px-4 py-3">
        <div class="flex-1 min-w-0">
            <p class="text-xs text-muted truncate">{{ localized($product, 'name') }}</p>
            <p class="text-base font-extrabold text-ink tabular-nums">
                @if($priceRange && $priceRange['min'] != $priceRange['max'])
                    {{ money($priceRange['min']) }} – {{ money($priceRange['max']) }}
                @else
                    {{ money($product->sale_price ?? $product->price) }}
                @endif
            </p>
        </div>
        <button type="button" onclick="document.getElementById('product-form').scrollIntoView({behavior:'smooth', block:'center'})" class="btn-primary !py-3 !px-5 text-sm">
            {{ $product->variants->count() ? __('messages.ui.select_options') : __('messages.ui.add_to_bag') }}
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
function productPage({ images, variantsMap, variantAttrMap, colorImagesMap, productAttrGroups, basePrice, baseSale, firstVariant, isImported, productId, productSlug, priceRange }) {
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
        adding: false,
        buying: false,
        priceRange:      priceRange || null,
        currentPrice:    priceRange ? priceRange.min : (baseSale ?? basePrice),
        currentOldPrice: priceRange ? null : (baseSale ? basePrice : null),
        validationMessage: '',
        isImported: isImported || false,
        productId: productId || null,
        productSlug: productSlug || null,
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
        liveStock: null,
        liveStockLoading: false,
        liveStockMessage: '',
        sizeStockLoading: false,
        sizeSoldOut: false,

        get displayPrice() {
            if (!this.selectedVariant && this.priceRange && this.priceRange.min !== this.priceRange.max) {
                const fmt = new Intl.NumberFormat('en-US');
                return fmt.format(Math.round(this.priceRange.min)) + ' - ' + fmt.format(Math.round(this.priceRange.max));
            }
            return new Intl.NumberFormat('en-US').format(Math.round(this.currentPrice));
        },
        // Highest quantity the stepper allows: the chosen variant's stock (or the product's), at most 10.
        get maxQty() {
            const v = this.selectedVariant ? this.variantsMap[this.selectedVariant] : null;
            const stock = Number(v ? v.stock : {{ (int) ($product->stock_quantity ?? 0) }});
            return Math.max(1, Math.min(10, stock > 0 ? stock : 10));
        },
        get totalPrice() {
            return new Intl.NumberFormat('en-US').format(Math.round(Number(this.currentPrice) * this.qty));
        },
        get displayOldPrice() {
            return this.currentOldPrice
                ? new Intl.NumberFormat('en-US').format(Math.round(this.currentOldPrice))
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
            if (this.adding || this.buying) return;
            this.adding = true;
            try { await this.addToBag(event.target); } finally { this.adding = false; }
        },

        // Checks the choices, adds the item and resolves true only when the cart took it.
        async addToBag(form) {
            if (this.qty > this.maxQty) this.qty = this.maxQty;
            if (!this.isVariantProduct()) {
                // For imported products, add color/size as hidden inputs
                if (this.isImported && this.liveStock === false) {
                    this.validationMessage = @js(__('messages.ui.msg_product_unavailable'));
                    return false;
                }
                if (this.isImported && this.sizeSoldOut) {
                    this.validationMessage = @js(__('messages.ui.msg_size_unavailable'));
                    return false;
                }
                if (this.isImported && this.liveColors.length > 0 && this.liveSelectedColorIdx === null) {
                    this.validationMessage = @js(__('messages.ui.msg_choose_color'));
                    return false;
                }
                if (this.isImported && this.liveSizes.length > 0 && this.liveSelectedSizeIdx === null) {
                    this.validationMessage = @js(__('messages.ui.msg_choose_size'));
                    return false;
                }

                // Add hidden inputs for live color/size
                if (this.liveSelectedColor) {
                    this.addOrUpdateHiddenInput(form, 'selected_color', this.liveSelectedColor);
                }
                if (this.liveSelectedSize) {
                    this.addOrUpdateHiddenInput(form, 'selected_size', this.liveSelectedSize);
                }

                return await this.submitCartAjax(form);
            }

            const colorGroup = this.getColorGroup();
            const secondaryGroup = this.getSecondaryGroup();

            const hasColor = colorGroup ? !!this.selectedAttrs[colorGroup.id] : true;
            const hasSize = secondaryGroup ? !!this.selectedAttrs[secondaryGroup.id] : true;

            if (!hasColor && !hasSize) {
                this.validationMessage = @js(__('messages.ui.msg_choose_color_size'));
                return false;
            }
            if (!hasColor) {
                this.validationMessage = @js(__('messages.ui.msg_choose_color'));
                return false;
            }
            if (!hasSize) {
                this.validationMessage = @js(__('messages.ui.msg_choose_size'));
                return false;
            }
            if (!this.selectedVariant) {
                this.validationMessage = @js(__('messages.ui.msg_choose_options'));
                return false;
            }

            this.validationMessage = '';
            return await this.submitCartAjax(form);
        },

        async submitCartAjax(form) {
            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content, 'X-Requested-With': 'XMLHttpRequest'},
                    body: formData
                });
                const data = await res.json().catch(() => ({}));
                const ok = res.ok && data.success !== false;
                if (ok) document.dispatchEvent(new CustomEvent('cart-updated'));
                const message = data.message || (data.errors ? Object.values(data.errors).flat()[0] : '');
                if (ok && message) {
                    this.$dispatch('toast', { message });
                } else if (!ok) {
                    this.validationMessage = message || @js(__('messages.ui.msg_add_failed'));
                }
                return ok;
            } catch (e) {
                form.submit();
                return false;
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
                        btn.classList.remove('border-gray-200', 'bg-white', 'text-muted-300');
                        btn.classList.add('border-red-300', 'bg-red-50', 'text-red-500');
                    } else {
                        btn.classList.remove('border-red-300', 'bg-red-50', 'text-red-500');
                        btn.classList.add('border-gray-200', 'bg-white', 'text-muted-300');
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
                this.currentPrice    = this.priceRange ? this.priceRange.min : (baseSale ?? basePrice);
                this.currentOldPrice = this.priceRange ? null : (baseSale ? basePrice : null);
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

        async handleBuyNow() {
            if (this.adding || this.buying) return;
            const form = document.getElementById('product-form');
            if (!form) return;
            this.buying = true;
            let ok = false;
            try { ok = await this.addToBag(form); } finally { if (!ok) this.buying = false; }
            // Go to checkout only once the item is really in the bag; keep the spinner while the page changes.
            if (ok) window.location.href = '{{ route("checkout.index") }}';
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

            // Load live details for imported products without stored variants
            if (this.isImported && this.productId && !this.isVariantProduct()) {
                this.loadLiveDetails();
            }

            // Real-time stock check — only when customer opens the product page.
            if (this.isImported && this.productSlug) {
                this.loadLiveStock();
            }
        },

        async loadLiveDetails() {
            this.liveLoading = true;
            this.liveError = '';
            try {
                const res = await fetch(`/api/live-product/${this.productId}`);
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
                this.liveError = @js(__('messages.ui.msg_live_error'));
            } finally {
                this.liveLoading = false;
            }
        },

        async loadLiveStock() {
            if (!this.productSlug) return;
            this.liveStockLoading = true;
            this.liveStock = null;
            try {
                const res = await fetch(`/api/live-stock/${encodeURIComponent(this.productSlug)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!res.ok) throw new Error('stock check failed');
                const data = await res.json();

                this._stockResult = {
                    in_stock: data.in_stock,
                    sizes: Array.isArray(data.sizes) ? data.sizes : [],
                    colors: Array.isArray(data.colors) ? data.colors : [],
                };
            } catch (e) {
                this._stockResult = null;
            } finally {
                this.liveStockLoading = false;
                // Apply the result only AFTER loading is turned off, so the
                // loading and result templates can never show at the same time.
                if (this._stockResult) {
                    this.liveStock = this._stockResult.in_stock;
                    this.liveSizes = this._stockResult.sizes;
                    this.liveColors = this._stockResult.colors;
                } else {
                    this.liveStock = null;
                }
            }
        },

        selectLiveColor(idx) {
            this.liveSelectedColorIdx = idx;
            this.liveSelectedColor = this.liveColors[idx] || '';
            this.validationMessage = '';
        },

        selectLiveSize(idx) {
            const size = this.liveSizes[idx];
            // Block selecting a sold-out size.
            if (size && size.available === false) {
                this.validationMessage = @js(__('messages.ui.msg_size_unavailable'));
                return;
            }
            this.liveSelectedSizeIdx = idx;
            this.liveSelectedSize = (size && typeof size === 'object') ? size.name : size;
            this.validationMessage = '';
            // Check the selected size availability from the already-fetched
            // live data (no extra call needed).
            this.checkSizeStock(this.liveSelectedSize);
        },

        checkSizeStock(sizeName) {
            if (!sizeName) return;
            const hit = (this.liveSizes || []).find(s => (typeof s === 'object' ? s.name : s) === sizeName);
            if (hit && hit.available === false) {
                this.sizeSoldOut = true;
                this.validationMessage = @js(__('messages.ui.msg_size_unavailable'));
            } else {
                this.sizeSoldOut = false;
            }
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
    "sku": "{{ $product->public_sku }}",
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