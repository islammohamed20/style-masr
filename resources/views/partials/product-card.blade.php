{{--
    Product card (shared by home, listing and related products).
    Variables:
      $product            Product model
      $wishlistProductIds array of product ids in the user's wishlist (optional)
      $eager              bool, load the image eagerly (optional)
--}}
@php
    $wishIds = $wishlistProductIds ?? [];
    $inWishlist = in_array($product->id, $wishIds);
    $productUrl = route('products.show', $product->slug);
    $src = function ($img) {
        if (!$img) return null;
        $path = $img->thumbnail_path ?: $img->image_path;
        return $path ? (str_starts_with($path, 'http') ? $path : asset('storage/' . $path)) : null;
    };
    $primarySrc = $src($product->primaryImage);
    $secondarySrc = null;
    if ($product->relationLoaded('images')) {
        $other = $product->images->first(fn ($i) => !$i->is_primary);
        $secondarySrc = $src($other);
        $primarySrc = $primarySrc ?: $src($product->images->first());
    }
    $onSale = $product->sale_price && $product->price > $product->sale_price;
    $finalPrice = $onSale ? $product->sale_price : $product->price;

    $variantsLoaded = $product->relationLoaded('activeVariants') ? $product->activeVariants
        : ($product->relationLoaded('variants') ? $product->variants : null);
    // Supplier products without stored variants load their sizes on the product page, so never add them blindly.
    $needsOptions = $variantsLoaded === null || $variantsLoaded->count() > 0 || str_starts_with((string) $product->sku, 'SHEIN-');
    // Imports flag every product as new for good; only trust the flag for a month.
    $isNew = $product->is_new && ($product->new_expires_at ? $product->new_expires_at >= now()->startOfDay() : $product->created_at?->gt(now()->subDays(30)));

    // Colours and sizes from the already-loaded variants (no extra queries per card)
    $options = \App\Support\ProductCardOptions::for($variantsLoaded);
    $colours = $options['colours'];
    $swatches = array_slice(array_filter($colours, fn ($c) => $c['code']), 0, 5);
    $sizeChips = array_slice($options['sizes'], 0, 4);
    $moreSizes = count($options['sizes']) - count($sizeChips);
@endphp
<article class="lux-card group relative flex flex-col bg-white rounded-sm overflow-hidden" data-pid="{{ $product->id }}">
    <div class="relative aspect-[3/4] bg-ivory-200 overflow-hidden">
        <a href="{{ $productUrl }}" class="absolute inset-0" tabindex="-1" aria-hidden="true">
            @if($primarySrc)
            <img src="{{ $primarySrc }}" alt="" loading="{{ !empty($eager) ? 'eager' : 'lazy' }}" decoding="async"
                 class="absolute inset-0 w-full h-full object-cover {{ $secondarySrc ? 'transition-opacity duration-300 md:group-hover:opacity-0' : '' }}">
            @if($secondarySrc)
            <img src="{{ $secondarySrc }}" alt="" loading="lazy" decoding="async"
                 class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300 md:group-hover:opacity-100">
            @endif
            @else
            <span class="absolute inset-0 flex items-center justify-center lux-wordmark !text-base text-muted-300" dir="ltr">Style&nbsp;Masr</span>
            @endif
        </a>

        <span class="absolute top-2 start-2 flex flex-col items-start gap-1 pointer-events-none">
            @if($onSale && $product->discount_percentage)
            <span class="badge-sale">{{ __('messages.ui.discount_off', ['percent' => (int) $product->discount_percentage]) }}</span>
            @endif
            @if($isNew)
            <span class="badge-new">{{ __('messages.ui.new_badge') }}</span>
            @endif
        </span>

        <button type="button" onclick="toggleWishlistAjax({{ $product->id }}, this)"
                class="wishlist-btn-card absolute top-1.5 end-1.5 w-10 h-10 rounded-full inline-flex items-center justify-center bg-white/90 text-ink {{ $inWishlist ? 'liked text-red-500' : '' }}"
                aria-label="{{ __('messages.ui.wishlist') }}: {{ localized($product, 'name') }}" aria-pressed="{{ $inWishlist ? 'true' : 'false' }}">
            <i class="{{ $inWishlist ? 'fas' : 'far' }} fa-heart text-[16px]"></i>
        </button>

        @if($needsOptions)
        <a href="{{ $productUrl }}#product-form" class="absolute bottom-2 end-2 w-10 h-10 rounded-full inline-flex items-center justify-center bg-paper text-ink shadow hover:bg-ink hover:text-paper transition"
           aria-label="{{ __('messages.ui.choose_options') }}: {{ localized($product, 'name') }}">
            <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5l-1 12H6.25l-1-12zM9 8.25V7a3 3 0 016 0v1.25"/></svg>
        </a>
        @else
        <button type="button" onclick="addToCartAjax({{ $product->id }}, this)" class="absolute bottom-2 end-2 w-10 h-10 rounded-full inline-flex items-center justify-center bg-paper text-ink shadow hover:bg-ink hover:text-paper transition"
                aria-label="{{ __('messages.ui.add_to_bag') }}: {{ localized($product, 'name') }}">
            <svg class="w-[21px] h-[21px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5l-1 12H6.25l-1-12zM9 8.25V7a3 3 0 016 0v1.25"/></svg>
        </button>
        @endif
    </div>

    <div class="px-2.5 pt-2.5 pb-3 flex flex-col gap-1 min-w-0">
        <h3 dir="auto" class="text-sm md:text-[15px] leading-snug truncate {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
            <a href="{{ $productUrl }}" class="hover:underline underline-offset-4">{{ localized($product, 'name') }}</a>
        </h3>
        <p class="flex items-baseline flex-wrap gap-x-2">
            <span class="{{ $onSale ? 'text-sale' : 'text-ink' }} font-extrabold text-[17px] md:text-[19px] leading-tight tabular-nums">{{ money($finalPrice) }}</span>
            @if($onSale)
            <s class="text-price-old text-[13px]">{{ money($product->price) }}</s>
            @endif
        </p>
        @if($colours)
        <p class="flex items-center gap-1.5 min-h-[18px] text-[12px] text-muted">
            @if($swatches)
            <span class="flex items-center gap-1" aria-hidden="true">
                @foreach($swatches as $c)
                <span class="w-4 h-4 rounded-full ring-1 ring-inset ring-ink/20"
                      style="background: {{ $c['code'] === 'multi' ? 'conic-gradient(#e53935, #fbc02d, #43a047, #1e88e5, #8e24aa, #e53935)' : $c['code'] }}"></span>
                @endforeach
            </span>
            @endif
            <span class="truncate">{{ count($colours) > 1 ? __('messages.ui.colours_count', ['count' => count($colours)]) : $colours[0]['name'] }}</span>
            @if(count($colours) > 1)<span class="sr-only">: {{ collect($colours)->pluck('name')->implode('، ') }}</span>@endif
        </p>
        @endif
        @if($sizeChips || $options['one_size'])
        <ul class="flex flex-nowrap items-center gap-1 overflow-hidden" aria-label="{{ __('messages.ui.sizes_label') }}">
            @foreach($sizeChips as $size)
            <li class="size-chip {{ $size['in_stock'] ? '' : 'size-chip-out' }}" dir="ltr">
                {{ $size['label'] }}@unless($size['in_stock'])<span class="sr-only"> ({{ __('messages.ui.out_of_stock_short') }})</span>@endunless
            </li>
            @endforeach
            @if($moreSizes > 0)
            <li class="text-[11px] text-muted ps-0.5" dir="ltr" aria-label="{{ __('messages.ui.more_sizes', ['count' => $moreSizes]) }}">+{{ $moreSizes }}</li>
            @elseif(!$sizeChips && $options['one_size'])
            <li class="size-chip !px-1.5">{{ __('messages.ui.one_size') }}</li>
            @endif
        </ul>
        @endif
        @if($product->rating > 0 && $product->reviews_count > 0)
        <p class="flex items-center gap-1 text-[13px] text-muted"><i class="fas fa-star text-[11px] text-[#F5A300]"></i>{{ number_format($product->rating, 1) }} <span>({{ $product->reviews_count }})</span></p>
        @endif
    </div>
</article>
