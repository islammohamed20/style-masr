@extends('layouts.frontend')

@section('title', __('messages.wishlist.title') . ' - Style Masr')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6">

    {{-- Header --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <i class="far fa-heart text-2xl" style="color:var(--gold);"></i>
            <div>
                <h1 class="text-xl font-bold leading-tight" style="color:var(--text-primary);">{{ __('messages.wishlist.title') }}</h1>
                <p class="text-xs" style="color:var(--text-hint);">
                    <span id="wishlist-count-label">{{ $wishlists->count() }}</span> {{ __('messages.products.products_count') }}
                </p>
            </div>
        </div>

        @if(!$wishlists->isEmpty())
        <div class="flex items-center gap-2">
            <button id="add-all-btn" type="button"
                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition active:scale-95"
                    style="background:var(--gold);"
                    onclick="addAllToCart()">
                    <i class="fas fa-shopping-bag text-xs"></i>
                <span>{{ __('messages.product.add_all_to_cart') }}</span>
            </button>
        </div>
        @endif
    </div>

    @if($wishlists->isEmpty())
    {{-- Empty State --}}
    <div class="flex flex-col items-center justify-center py-20 text-center" style="color:var(--text-hint);">
        <div class="mb-6 flex h-28 w-28 items-center justify-center rounded-full" style="background:var(--gold-light);">
            <i class="far fa-heart text-5xl" style="color:var(--gold);"></i>
        </div>
        <p class="mb-1 text-lg font-bold" style="color:var(--text-primary);">{{ __('messages.wishlist.title') }} فارغة</p>
        <p class="mb-6 max-w-sm text-sm">أضيفي منتجاتك المفضلة هنا لتجديها بسهولة لاحقاً وتتبعي أسعارها.</p>
        <a href="{{ route('products.index') }}"
           class="rounded-lg px-6 py-3 font-semibold text-white transition active:scale-95"
           style="background:var(--black-primary);">
            {{ __('messages.products.all_products') }}
        </a>
    </div>
    @else
    {{-- Grid --}}
    <div id="wishlist-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">

        @foreach($wishlists as $wish)
        @php $product = $wish->product; @endphp
        @if($product)
        <div class="wishlist-card group relative flex flex-col overflow-hidden rounded-2xl border border-gray-50 bg-white shadow-soft transition-all duration-300 hover:shadow-hover"
             data-wishlist-id="{{ $wish->id }}"
             data-product-id="{{ $product->id }}">

            {{-- Image --}}
            <div class="relative block flex-shrink-0 overflow-hidden">
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                @if($product->primaryImage)
                @php
                    $imgPath = $product->primaryImage->thumbnail_path ?? $product->primaryImage->image_path;
                    $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                @endphp
                <img src="{{ $imgUrl }}"
                     alt="{{ localized($product, 'name') }}" loading="lazy"
                     class="h-44 w-full object-cover transition duration-500 group-hover:scale-105 md:h-56">
                @else
                <div class="flex h-44 w-full items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 md:h-56">
                    <i class="fas fa-image text-4xl text-gray-300"></i>
                </div>
                @endif
                </a>

                {{-- Remove button (top-left) --}}
                <button type="button"
                        class="absolute left-2 top-2 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-red-500 shadow-sm backdrop-blur transition hover:bg-red-500 hover:text-white active:scale-90"
                        title="{{ __('messages.product.remove_from_wishlist') }}"
                        onclick="removeFromWishlist(event, {{ $wish->id }}, this)">
                    <i class="fas fa-trash-alt text-sm"></i>
                </button>

                {{-- Discount badge --}}
                @if($product->discount_percentage)
                <span class="absolute right-2 top-2 z-10 rounded-full bg-red-500 px-2.5 py-1 text-[10px] font-bold text-white shadow-sm">
                    -{{ $product->discount_percentage }}%
                </span>
                @endif
            </div>

            {{-- Details --}}
            <div class="flex flex-1 flex-col p-3">
                @if($product->brand)
                <p class="mb-1 text-[10px] font-medium uppercase tracking-wider text-gray-400">{{ localized($product->brand, 'name') }}</p>
                @endif

                <a href="{{ route('products.show', $product->slug) }}"
                   class="mb-2 block flex-1 text-sm font-semibold leading-snug text-gray-800 line-clamp-2 transition hover:text-primary-600">
                    {{ localized($product, 'name') }}
                </a>

                {{-- Rating --}}
                <div class="mb-2 flex items-center gap-1">
                    <div class="flex text-amber-400 text-xs">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star{{ $i <= round($product->rating_avg ?? 4) ? '' : ' opacity-25' }}"></i>
                        @endfor
                    </div>
                    <span class="text-[10px] text-gray-400">({{ $product->reviews_count ?? $product->rating_count ?? 0 }})</span>
                </div>

                {{-- Price --}}
                <div class="mb-3 flex items-baseline gap-2">
                    <span class="text-base font-bold text-gray-900">{{ number_format($product->price, 0) }} ج.م</span>
                    @if($product->compare_price)
                    <span class="text-xs text-gray-400 line-through">{{ number_format($product->compare_price, 0) }} ج.م</span>
                    @endif
                </div>

                {{-- Actions --}}
                <div class="mt-auto flex gap-2">
                    <button type="button"
                            class="flex-1 rounded-xl bg-gray-900 py-2 text-xs font-semibold text-white transition hover:bg-gray-700 active:scale-95"
                            onclick="addWishlistToCart({{ $product->id }}, this)">
                        <i class="fas fa-shopping-bag text-xs"></i>
                        <span class="ms-1">{{ __('messages.product.add_to_cart') }}</span>
                    </button>
                </div>
            </div>
        </div>
        @endif
        @endforeach

    </div>
    @endif
</div>

{{-- Toast container --}}
<div id="wishlist-toast" class="pointer-events-none fixed bottom-24 left-1/2 z-50 -translate-x-1/2 translate-y-4 rounded-xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white opacity-0 shadow-lg transition-all duration-300"></div>

@endsection

@push('scripts')
<script>
function showWishlistToast(msg) {
    const t = document.getElementById('wishlist-toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.remove('opacity-0', 'translate-y-4');
    clearTimeout(window.__wlToast);
    window.__wlToast = setTimeout(() => {
        t.classList.add('opacity-0', 'translate-y-4');
    }, 2200);
}

function getCsrf() {
    return document.querySelector('meta[name=csrf-token]')?.content;
}

function updateWishlistCount() {
    fetch('/api/counts', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(d => {
            const label = document.getElementById('wishlist-count-label');
            if (label) label.textContent = d.wishlist_count || 0;
            const wb = document.getElementById('wishlist-badge-desktop');
            if (wb) wb.textContent = d.wishlist_count || 0;
            const wbm = document.getElementById('wishlist-badge-mobile');
            if (wbm) {
                wbm.textContent = d.wishlist_count || 0;
                wbm.style.display = d.wishlist_count > 0 ? 'flex' : 'none';
            }
        })
        .catch(() => {});
}

function removeFromWishlist(e, wishId, btn) {
    if (e) { e.preventDefault(); e.stopPropagation(); }
    const card = btn.closest('.wishlist-card');
    fetch('/wishlist/' + wishId, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': getCsrf(),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(r => {
        if (!r.ok) throw new Error('bad status');
        return r.json();
    })
    .then(() => {
        if (card) {
            card.style.transition = 'all .3s ease';
            card.style.opacity = '0';
            card.style.transform = 'scale(.9)';
            setTimeout(() => {
                card.remove();
                checkEmptyState();
                updateWishlistCount();
                document.dispatchEvent(new CustomEvent('wishlist-updated'));
            }, 300);
        }
        showWishlistToast('{{ __("messages.wishlist.removed") }}');
    })
    .catch(() => {
        showWishlistToast('{{ __("messages.wishlist.error_try_again") }}');
    });
}

function addWishlistToCart(productId, btn) {
    btn.disabled = true;
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin text-xs"></i>';

    const form = document.createElement('form');
    form.action = '{{ route("cart.add") }}';
    form.method = 'POST';
    form.innerHTML = '@csrf<input type="hidden" name="product_id" value="' + productId + '"><input type="hidden" name="quantity" value="1">';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': getCsrf(),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: new FormData(form)
    })
    .then(r => r.json())
    .then(d => {
        document.dispatchEvent(new CustomEvent('cart-updated'));
        showWishlistToast('{{ __("messages.wishlist.added") }}');
    })
    .catch(() => {
        showWishlistToast('{{ __("messages.wishlist.error_try_again") }}');
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = original;
    });
}

function addAllToCart() {
    const btn = document.getElementById('add-all-btn');
    if (!btn) return;
    const cards = document.querySelectorAll('.wishlist-card');
    if (!cards.length) return;

    btn.disabled = true;
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin text-xs"></i> <span>جارٍ الإضافة...</span>';

    let done = 0;
    let failed = 0;
    cards.forEach(card => {
        const pid = card.dataset.productId;
        const form = document.createElement('form');
        form.action = '{{ route("cart.add") }}';
        form.method = 'POST';
        form.innerHTML = '@csrf<input type="hidden" name="product_id" value="' + pid + '"><input type="hidden" name="quantity" value="1">';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': getCsrf(),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: new FormData(form)
        })
        .catch(() => { failed++; })
        .finally(() => {
            done++;
            if (done === cards.length) {
                document.dispatchEvent(new CustomEvent('cart-updated'));
                showWishlistToast(failed > 0
                    ? '{{ __("messages.wishlist.add_all_partial") }}'
                    : '{{ __("messages.wishlist.add_all_success") }}');
                btn.disabled = false;
                btn.innerHTML = original;
            }
        });
    });
}

function checkEmptyState() {
    const grid = document.getElementById('wishlist-grid');
    if (grid && grid.children.length === 0) {
        location.reload();
    }
}
</script>
@endpush
