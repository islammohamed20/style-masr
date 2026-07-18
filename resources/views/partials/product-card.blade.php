{{--
    Reusable Product Card Partial
    Variables:
    - $product  : Product model
    - $badge    : 'new' | 'bestseller' | null
--}}
<div class="group relative bg-white rounded-2xl overflow-hidden shadow-soft hover:shadow-hover transition-all duration-300 border border-gray-50 flex flex-col">

    {{-- Product Image --}}
    <a href="{{ route('products.show', $product->slug) }}" class="block relative overflow-hidden flex-shrink-0">
        @if($product->primaryImage)
        @php
            $imagePath = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
            $imageUrl = str_starts_with($imagePath, 'http') ? $imagePath : asset('storage/' . $imagePath);
        @endphp
        <img src="{{ $imageUrl }}"
             alt="{{ localized($product, 'name') }}" loading="lazy"
             class="w-full h-48 md:h-60 object-cover group-hover:scale-105 transition duration-500">
        @else
        <div class="w-full h-48 md:h-60 bg-gradient-to-br from-gray-100 to-gray-200 flex flex-col items-center justify-center text-gray-300">
            <i class="fas fa-image text-4xl mb-2"></i>
            <span class="text-xs">{{ __('messages.products.no_image') }}</span>
        </div>
        @endif

        {{-- Badges --}}
        <div class="absolute top-2 right-2 flex flex-col gap-1">
            @if(isset($badge) && $badge === 'new')
                <span class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    جديد ✨
                </span>
            @elseif(isset($badge) && $badge === 'bestseller')
                <span class="bg-orange-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    {{ __('messages.products.bestseller') }}
                </span>
            @endif

            @if($product->discount_percentage)
                <span class="bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif
        </div>

    </a>

    {{-- Product Details --}}
    <div class="p-3 md:p-4 flex flex-col flex-1">

        {{-- Brand --}}
        @if($product->brand)
        <p class="text-[10px] text-gray-400 mb-1 font-medium uppercase tracking-wider">{{ localized($product->brand, 'name') }}</p>
        @endif

        {{-- Name --}}
        <a href="{{ route('products.show', $product->slug) }}"
           class="font-semibold text-gray-800 text-sm leading-snug line-clamp-2 mb-2 hover:text-primary-600 transition flex-1 block">
            {{ localized($product, 'name') }}
        </a>

        {{-- Rating --}}
        @if($product->rating > 0)
        <div class="flex items-center gap-1 mb-2">
            <div class="flex text-amber-400 text-xs">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star{{ $i <= round($product->rating) ? '' : ' opacity-25' }}"></i>
                @endfor
            </div>
            <span class="text-[10px] text-gray-400">({{ $product->reviews_count }})</span>
        </div>
        @endif

        {{-- Price --}}
        <div class="flex items-baseline gap-2 mb-2">
            @if($product->sale_price)
            <span class="text-primary-600 font-bold text-sm md:text-base">{{ number_format($product->sale_price) }} ج.م</span>
            <span class="text-gray-300 line-through text-xs">{{ number_format($product->price) }}</span>
            @else
            <span class="text-primary-600 font-bold text-sm md:text-base">{{ number_format($product->price) }} ج.م</span>
            @endif
        </div>

        {{-- Variant Attributes (color swatches / size labels) --}}
        <div class="h-5 overflow-hidden mb-1">
            @php
                $displayedGroups = [];
                $colorValues = [];
                $sizeValues = [];
                $cardVariants = $product->relationLoaded('activeVariants') ? $product->activeVariants : ($product->variants ?? collect());
                if ($cardVariants && $cardVariants->count()) {
                    $avAttrs = \Illuminate\Support\Facades\Cache::remember('card_attributes', 3600, function() {
                        return \App\Models\Attribute::with(['values' => fn($q) => $q->orderBy('order')])
                            ->where('is_visible', true)->get()->keyBy('id');
                    });
                    $valueToAttr = \Illuminate\Support\Facades\Cache::remember('card_value_to_attr', 3600, function() {
                        return \App\Models\AttributeValue::query()->pluck('attribute_id', 'id')->toArray();
                    });
                    foreach ($cardVariants as $v) {
                        $vAttrs = $v->attributes ?? [];
                        foreach ($vAttrs as $aKey => $vid) {
                            $aid = is_numeric($aKey) ? ($valueToAttr[$vid] ?? null) : $aKey;
                            if (!$aid) continue;
                            if (!isset($avAttrs[$aid])) continue;
                            $attr = $avAttrs[$aid];
                            $val = $attr->values->firstWhere('id', $vid);
                            if (!$val) continue;
                            if ($attr->type === 'color' && $val->color_code) {
                                $key = 'c_' . $vid;
                                if (!isset($colorValues[$key])) {
                                    $colorValues[$key] = $val->color_code;
                                }
                            } else {
                                $key = 's_' . $aid . '_' . $vid;
                                if (!isset($sizeValues[$key])) {
                                    $sizeValues[$key] = $val->value_ar;
                                }
                            }
                        }
                    }
                }
            @endphp
            @if(!empty($colorValues) || !empty($sizeValues))
            <div class="flex items-center gap-1.5 flex-nowrap overflow-hidden">
                @foreach(array_slice($colorValues, 0, 5) as $code)
                <span class="w-3.5 h-3.5 rounded-full border border-gray-300 inline-block flex-shrink-0" style="background:{{ $code }}" title="{{ $code }}"></span>
                @endforeach
                @if(!empty($colorValues) && !empty($sizeValues))
                <span class="text-[10px] text-gray-300 mx-0.5">|</span>
                @endif
                @foreach(array_slice($sizeValues, 0, 3) as $label)
                <span class="text-[10px] font-semibold text-gray-500 uppercase flex-shrink-0">{{ $label }}</span>
                @endforeach
                @if(count($colorValues) > 5 || count($sizeValues) > 3)
                <span class="text-[10px] text-gray-400 flex-shrink-0">+{{ max(0, count($colorValues) - 5) + max(0, count($sizeValues) - 3) }}</span>
                @endif
            </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex gap-2 mt-auto">
            {{-- Add to Cart --}}
            <button type="button"
                    onclick="addToCartAjax({{ $product->id }}, this)"
                    class="flex-1 bg-gray-900 hover:bg-gray-700 active:scale-95 text-white text-xs md:text-sm font-semibold py-2 md:py-2.5 rounded-xl transition-all duration-200 flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fas fa-shopping-bag text-xs"></i>
                <span>{{ __('messages.product.add_to_cart') }}</span>
            </button>

            {{-- Wishlist --}}
            <button type="button"
                    onclick="toggleWishlistAjax({{ $product->id }}, this)"
                    class="w-9 h-9 md:w-10 md:h-10 rounded-xl border border-gray-200 flex items-center justify-center
                           text-gray-400 hover:text-red-500 hover:border-red-200 hover:bg-red-50
                           active:scale-95 transition-all duration-200"
                    title="{{ __('messages.product.add_to_wishlist') }}">
                <i class="fas fa-heart text-sm"></i>
            </button>
        </div>

    </div>
</div>
