@extends('layouts.frontend')

@section('title', 'Style Masr — ' . __('messages.site_tagline'))
@section('description', __('messages.ui.footer_about'))
@section('body_bg', 'bg-ivory')

@section('content')
@php
    $isRtl = app()->getLocale() === 'ar';
    $storefront = app(\App\Services\StorefrontService::class);
    $sliderInterval = max(3500, (int) \App\Models\Setting::get('slider_desktop_interval', 6000));
    $freeShipAmount = money(\App\Models\Setting::get('free_shipping_threshold', 500));
    $catName = fn ($cat) => $isRtl ? $cat['name_ar'] : ($cat['name_en'] ?: $cat['name_ar']);
    $listing = fn ($params = []) => route('products.index', $params);

    // Small tiles beside the hero: banners on one side, categories on the other.
    $sideTiles = $sideBanners->map(fn ($b) => [
        'title' => localized($b, 'title'),
        'url' => $b->link_url ?: $listing(),
        'image' => $storefront->imageUrl($b->image_desktop ?: $b->image_mobile),
    ])->filter(fn ($t) => $t['image'])->values();
    $categoryTiles = $categories->filter(fn ($c) => $c['cover'])->take(3)->map(fn ($c) => [
        'title' => $catName($c),
        'url' => $listing(['category' => $c['slug']]),
        'image' => $c['cover'],
    ])->values();
    if ($categoryTiles->count() < 3) $categoryTiles = collect();

    $trust = array_filter([
        app(\App\Services\Payment\PaymentService::class)->isAvailable('cod') ? ['M3 6.5h18v11H3zM12 14.6a2.6 2.6 0 100-5.2 2.6 2.6 0 000 5.2z', __('messages.ui.cod')] : null,
        ['M3 7h11v9H3zM14 10h4l3 3v3h-7M7 19.7a1.7 1.7 0 100-3.4 1.7 1.7 0 000 3.4zM17.5 19.7a1.7 1.7 0 100-3.4 1.7 1.7 0 000 3.4z', __('messages.ui.ship_free_over', ['amount' => $freeShipAmount])],
        ['M4 9h14l-3-3M20 15H6l3 3', __('messages.ui.returns_14')],
    ]);

    $tabs = collect([
        ['label' => __('messages.ui.for_you'), 'url' => $listing(['per' => 20, 'seed' => $feedSeed])],
        ['label' => __('messages.ui.new_in'), 'url' => $listing(['per' => 20, 'filter' => 'new'])],
    ])->concat($categories->take(5)->map(fn ($c) => ['label' => $catName($c), 'url' => $listing(['per' => 20, 'category' => $c['slug']])]));
@endphp

{{-- ============ HERO ============ --}}
<div class="lg:container-lux lg:pt-3.5">
    <div class="flex gap-3.5">
        @if($sideTiles->isNotEmpty())
        <div class="hidden lg:flex flex-col gap-3.5 w-[230px] xl:w-[250px] shrink-0">
            @foreach($sideTiles as $tile)@include('partials.home-tile', $tile)@endforeach
        </div>
        @endif

        <section class="relative flex-1 min-w-0 h-[260px] sm:h-[340px] lg:h-[390px] bg-sand lg:rounded-sm overflow-hidden" aria-roledescription="carousel"
                 x-data="{ i: 0, n: {{ max(1, $heroBanners->count()) }}, t: null,
                           start() { if (this.n > 1 && !matchMedia('(prefers-reduced-motion: reduce)').matches) this.t = setInterval(() => this.i = (this.i + 1) % this.n, {{ $sliderInterval }}) },
                           go(k) { this.i = (k + this.n) % this.n; clearInterval(this.t); this.start() } }"
                 x-init="start()">
            @forelse($heroBanners as $index => $banner)
            <div class="absolute inset-0 grid grid-cols-2 transition-opacity duration-500" :class="i === {{ $index }} ? 'opacity-100 z-10' : 'opacity-0 pointer-events-none'" :aria-hidden="i !== {{ $index }}" @if($index > 0) x-cloak @endif>
                <div class="flex flex-col items-start justify-center gap-2.5 lg:gap-4 p-4 sm:p-8 {{ $heroBanners->count() > 1 ? 'lg:ps-16' : 'lg:ps-10' }}">
                    <h1 class="font-extrabold leading-tight text-[25px] sm:text-4xl xl:text-[42px] xl:leading-tight">{{ localized($banner, 'title') ?: __('messages.ui.hero_title') }}</h1>
                    <p class="text-sm lg:text-[17px] leading-relaxed line-clamp-3">{{ localized($banner, 'description') ?: __('messages.ui.hero_text') }}</p>
                    <a href="{{ $banner->link_url ?: $listing() }}" class="btn-primary !px-4 !py-2.5 lg:!px-7 lg:!py-3 text-sm lg:text-base">{{ localized($banner, 'link_text') ?: __('messages.ui.shop_now') }}</a>
                </div>
                <picture class="block h-full min-w-0">
                    @if($banner->image_mobile)<source media="(max-width: 767px)" srcset="{{ $storefront->imageUrl($banner->image_mobile) }}">@endif
                    <img src="{{ $storefront->imageUrl($banner->image_desktop ?: $banner->image_mobile) }}" alt="" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}" class="w-full h-full object-cover object-top">
                </picture>
            </div>
            @empty
            <div class="absolute inset-0 flex flex-col items-start justify-center gap-4 p-6 lg:p-12">
                <h1 class="font-extrabold leading-tight text-3xl lg:text-5xl">{{ __('messages.ui.hero_title') }}</h1>
                <p class="text-[15px] lg:text-lg max-w-md leading-relaxed">{{ __('messages.ui.hero_text') }}</p>
                <a href="{{ $listing() }}" class="btn-primary">{{ __('messages.ui.shop_now') }}</a>
            </div>
            @endforelse

            @if($heroBanners->count() > 1)
            @foreach([['start-3', 'i - 1', 'M9 5l7 7-7 7', 'Previous'], ['end-3', 'i + 1', 'M15 5l-7 7 7 7', 'Next']] as [$side, $step, $path, $label])
            <button type="button" @click="go({{ $step }})" class="hidden lg:inline-flex absolute z-20 {{ $side }} top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 items-center justify-center hover:bg-white ltr:-scale-x-100" aria-label="{{ $label }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
            </button>
            @endforeach
            <div class="absolute z-20 bottom-2 inset-x-0 flex justify-center">
                @foreach($heroBanners as $index => $banner)
                <button type="button" @click="go({{ $index }})" class="p-2" aria-label="{{ $index + 1 }} / {{ $heroBanners->count() }}"><span class="block h-1.5 rounded-full transition-all" :class="i === {{ $index }} ? 'w-6 bg-ink' : 'w-1.5 bg-ink/40'"></span></button>
                @endforeach
            </div>
            @endif
        </section>

        @if($categoryTiles->isNotEmpty())
        <div class="hidden lg:flex flex-col gap-3.5 w-[230px] xl:w-[250px] shrink-0">
            @foreach($categoryTiles as $tile)@include('partials.home-tile', $tile)@endforeach
        </div>
        @endif
    </div>
</div>

<div class="container-lux pt-2 lg:pt-6 space-y-2 lg:space-y-6 !px-2 sm:!px-5 lg:!px-6">

    {{-- ============ TRUST (mobile sits right under the hero) ============ --}}
    <ul class="panel lg:hidden grid grid-cols-2 gap-x-2 px-2 py-3 text-[13px] font-bold">
        @foreach(array_slice($trust, 0, 2) as [$icon, $text])
        <li class="flex items-center justify-center gap-1.5">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $text }}
        </li>
        @endforeach
    </ul>

    {{-- ============ CATEGORIES: one row, swipe when there are more than fit ============ --}}
    @if($categories->count() > 1)
    <nav class="panel relative py-4 lg:py-5" aria-label="{{ __('messages.ui.shop_by_category') }}" x-data="hScroll()">
        <div x-ref="track" @scroll.passive="update()" class="overflow-x-auto scrollbar-hide snap-x">
            <div class="flex w-max mx-auto gap-0.5 px-1 lg:gap-3 lg:px-3">
                @foreach($categories->take(16) as $cat)
                <a href="{{ $listing(['category' => $cat['slug']]) }}" class="group snap-start shrink-0 w-[70px] lg:w-[124px] flex flex-col items-center gap-2 text-[13px] lg:text-[15px] text-center leading-snug">
                    <span class="block w-[64px] h-[64px] rounded-[22px] lg:w-[104px] lg:h-[104px] lg:rounded-[38px] overflow-hidden bg-ivory-200">
                        @if($cat['cover'])<img src="{{ $cat['cover'] }}" alt="" loading="lazy" class="w-full h-full object-cover object-top transition duration-300 group-hover:scale-105">@endif
                    </span>
                    <span class="line-clamp-2">{{ $catName($cat) }}</span>
                </a>
                @endforeach
            </div>
        </div>
        @include('partials.hscroll-arrows')
    </nav>
    @endif

    {{-- ============ PRODUCT ROWS (deals, best sellers, new in, budget): full width, swipe for more ============ --}}
    @foreach($panels as $panel)
    <section class="panel relative p-2.5 lg:p-4" x-data="hScroll()">
        <a href="{{ $panel['url'] }}" class="flex items-center justify-between mb-2.5 lg:mb-3.5">
            <h2 class="text-base lg:text-xl font-extrabold">{{ $panel['title'] }}</h2>
            <span class="flex items-center gap-1 text-[13px] lg:text-sm text-muted">{{ __('messages.ui.view_all') }}
                <svg class="w-4 h-4 ltr:rotate-180" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg>
            </span>
        </a>
        <div x-ref="track" @scroll.passive="update()" class="flex gap-2 lg:gap-3 overflow-x-auto scrollbar-hide snap-x">
            @foreach($panel['products'] as $p)
            @php $cut = $p->sale_price && $p->sale_price < $p->price; @endphp
            <a href="{{ route('products.show', $p->slug) }}" class="group snap-start shrink-0 w-[38%] sm:w-[23%] lg:w-[calc((100%-5*0.75rem)/6)] min-w-0" aria-label="{{ localized($p, 'name') }}">
                <span class="block aspect-[3/4] rounded overflow-hidden bg-ivory-200">
                    <img src="{{ $storefront->imageUrl($p->primaryImage->thumbnail_path ?: $p->primaryImage->image_path) }}" alt="" loading="lazy" class="w-full h-full object-cover transition duration-300 group-hover:scale-[1.03]">
                </span>
                <span class="block mt-1.5 font-extrabold text-[15px] lg:text-[17px] tabular-nums truncate {{ $cut ? 'text-sale' : '' }}">{{ money($p->final_price) }}</span>
                <span dir="auto" class="block text-[13px] text-muted truncate {{ $isRtl ? 'text-right' : 'text-left' }}">{{ $cut ? __('messages.ui.was', ['amount' => money($p->price)]) : localized($p, 'name') }}</span>
            </a>
            @endforeach
        </div>
        @include('partials.hscroll-arrows')
    </section>
    @endforeach

    {{-- ============ TRUST (desktop) ============ --}}
    <ul class="panel hidden lg:flex justify-around px-5 py-4 text-[15px] font-bold">
        @foreach($trust as [$icon, $text])
        <li class="flex items-center gap-2.5">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $text }}
        </li>
        @endforeach
    </ul>

    {{-- ============ FLASH SALE (only when there is one) ============ --}}
    @if($flashSales->isNotEmpty())
    <section class="panel p-3 lg:p-4">
        <div class="section-header">
            <h2 class="section-title">{{ __('messages.ui.flash_sale') }}</h2>
            <a href="{{ $listing(['filter' => 'sale']) }}" class="section-link">{{ __('messages.ui.view_all') }}</a>
        </div>
        <div class="flex lg:grid lg:grid-cols-5 gap-2.5 lg:gap-3.5 overflow-x-auto scrollbar-hide">
            @foreach($flashSales as $sale)
            @php $fp = $sale->product; @endphp
            <a href="{{ route('products.show', $fp->slug) }}" class="block shrink-0 w-[42%] sm:w-[28%] lg:w-auto">
                <span class="relative block aspect-[3/4] rounded overflow-hidden bg-ivory-200">
                    @if($fp->primaryImage)<img src="{{ $storefront->imageUrl($fp->primaryImage->thumbnail_path ?: $fp->primaryImage->image_path) }}" alt="" loading="lazy" class="w-full h-full object-cover">@endif
                    @if($sale->ends_at)
                    <span class="absolute bottom-2 start-2 rounded bg-white px-2 py-1 text-xs font-bold tabular-nums" data-flash-countdown="{{ $sale->ends_at->timestamp }}">{{ __('messages.ui.ends_in') }} <span dir="ltr"><span class="cd-h">00</span>:<span class="cd-m">00</span>:<span class="cd-s">00</span></span></span>
                    @endif
                </span>
                <span dir="auto" class="block mt-2 text-sm truncate {{ $isRtl ? 'text-right' : 'text-left' }}">{{ localized($fp, 'name') }}</span>
                <span class="flex items-baseline gap-2"><span class="text-sale font-extrabold text-lg tabular-nums">{{ money($sale->sale_price) }}</span>@if($fp->price > $sale->sale_price)<s class="text-price-old text-[13px]">{{ money($fp->price) }}</s>@endif</span>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ============ FEED ============ --}}
    @if($feed->isNotEmpty())
    <section x-data="homeFeed(@js($tabs->values()), {{ $feed->hasMorePages() ? 'true' : 'false' }})" class="pt-1">
        @if($categories->count() > 1)
        <div class="flex lg:justify-center gap-6 lg:gap-8 overflow-x-auto scrollbar-hide px-1 mb-2 lg:mb-4 text-base lg:text-lg" role="tablist">
            @foreach($tabs as $k => $tab)
            <button type="button" role="tab" @click="open({{ $k }})" :aria-selected="tab === {{ $k }}" :class="tab === {{ $k }} ? 'font-extrabold border-ink' : 'border-transparent hover:border-line-strong'"
                    class="shrink-0 min-h-[44px] border-b-[3px] whitespace-nowrap">{{ $tab['label'] }}</button>
            @endforeach
        </div>
        @endif
        <div x-ref="grid" class="market-grid sm:grid-cols-3 lg:grid-cols-5 transition-opacity" :class="loading && 'opacity-50'" aria-live="polite">
            @foreach($feed as $product)
                @include('partials.product-card', ['product' => $product, 'wishlistProductIds' => $wishlistProductIds])
            @endforeach
        </div>
        <p x-show="failed" x-cloak class="mt-6 text-center text-sale font-bold">{{ __('messages.ui.feed_error') }}</p>
        <div class="mt-6 text-center" x-show="more" @if(!$feed->hasMorePages()) x-cloak @endif>
            <button type="button" @click="next()" :disabled="loading" class="btn-outline min-w-[200px]">{{ __('messages.ui.see_more') }}</button>
        </div>
    </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
// A row that scrolls sideways; the arrows show (on wide screens) only when there is more to see that way.
function hScroll() {
    return {
        canPrev: false, canNext: false,
        init() { this.$nextTick(() => this.update()); addEventListener('resize', () => this.update(), { passive: true }); },
        update() {
            const t = this.$refs.track; if (!t) return;
            const max = t.scrollWidth - t.clientWidth, pos = Math.abs(t.scrollLeft);
            this.canPrev = pos > 4; this.canNext = max - pos > 4;
        },
        move(dir) {
            const t = this.$refs.track, rtl = getComputedStyle(t).direction === 'rtl';
            t.scrollBy({ left: dir * (rtl ? -1 : 1) * t.clientWidth * 0.8, behavior: 'smooth' });
        },
    };
}
// Home feed: every tab is a listing URL, so the cards come from the listing page itself.
function homeFeed(tabs, more) {
    return {
        tab: 0, page: 1, more: more, loading: false, failed: false, request: 0,
        open(k) { if (k === this.tab && !this.failed) return; this.tab = k; this.page = 0; this.load(true); },
        next() { this.load(false); },
        load(replace) {
            var self = this, id = ++this.request, url = new URL(tabs[this.tab].url);
            url.searchParams.set('page', this.page + 1);
            this.loading = true; this.failed = false;
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) {
                    if (id !== self.request) return;
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var cards = doc.querySelectorAll('#products-grid > *');
                    if (replace) self.$refs.grid.replaceChildren();
                    cards.forEach(function (card) { self.$refs.grid.appendChild(card); });
                    self.page++;
                    self.more = !!doc.getElementById('load-more-btn');
                })
                .catch(function () { if (id === self.request) self.failed = true; })
                .finally(function () { if (id === self.request) self.loading = false; });
        }
    };
}
(function () {
    var els = document.querySelectorAll('[data-flash-countdown]');
    if (!els.length) return;
    var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
    var tick = function () {
        els.forEach(function (el) {
            var diff = Math.max(0, Math.floor(parseInt(el.dataset.flashCountdown, 10) - Date.now() / 1000));
            el.querySelector('.cd-h').textContent = pad(Math.floor(diff / 3600));
            el.querySelector('.cd-m').textContent = pad(Math.floor((diff % 3600) / 60));
            el.querySelector('.cd-s').textContent = pad(diff % 60);
        });
    };
    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush
