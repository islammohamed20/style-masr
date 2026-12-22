{{--
    Storefront chrome: header with search, category bar, menu drawer.
    Shares the Alpine state declared on <body>: mobileMenuOpen.
--}}
@php
    $isRtl = app()->getLocale() === 'ar';
    $navCategories = app(\App\Services\StorefrontService::class)->categories();
    $catName = fn ($cat) => $isRtl ? $cat['name_ar'] : ($cat['name_en'] ?: $cat['name_ar']);
    $currentFilter = request('filter');
    $currentSortNav = request('sort');
    $navLinks = [
        ['label' => __('messages.ui.new_in'), 'href' => route('products.index', ['filter' => 'new']), 'active' => $currentFilter === 'new'],
        ['label' => __('messages.ui.bestsellers'), 'href' => route('products.index', ['sort' => 'popular']), 'active' => $currentSortNav === 'popular'],
        ['label' => __('messages.ui.shop_all'), 'href' => route('products.index'), 'active' => false],
    ];
    $otherLocale = $isRtl ? 'en' : 'ar';
    $switchUrl = route('language.switch', ['locale' => $otherLocale, 'redirect' => url()->full()]);
@endphp

{{-- ============ HEADER ============ --}}
<header id="site-header" class="sticky top-0 z-50 bg-bar text-ink">
    <div class="container-lux flex flex-wrap lg:flex-nowrap items-center gap-x-2 lg:gap-x-10 py-1.5 lg:py-3">
        <button type="button" @click="mobileMenuOpen = true" class="lux-icon-btn inline-flex lg:hidden -ms-2.5" aria-label="{{ __('messages.ui.menu') }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <a href="{{ route('home') }}" class="flex items-center" aria-label="Style Masr">
            @include('partials.site-logo')
        </a>

        <form action="{{ route('products.index') }}" method="GET" role="search"
              class="order-last lg:order-none min-w-0 basis-full lg:basis-0 lg:flex-1 mt-0.5 mb-1.5 lg:my-0 flex h-11 bg-ivory-200 rounded-[6px] p-[3px]">
            <input type="search" name="search" value="{{ request('search') }}" aria-label="{{ __('messages.ui.search') }}"
                   placeholder="{{ __('messages.ui.search_placeholder') }}"
                   class="flex-1 min-w-0 border-0 bg-transparent px-3.5 py-0 text-[15px] text-ink placeholder:text-muted-300 focus:ring-0">
            <button type="submit" class="w-14 shrink-0 rounded bg-ink text-paper inline-flex items-center justify-center hover:bg-ink-700" aria-label="{{ __('messages.ui.search') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" d="M20 20l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
            </button>
        </form>

        <div class="flex items-center ms-auto lg:ms-0 -me-2.5">
            <div class="relative hidden lg:block" x-data="{ open: false }" @mouseleave="open = false">
                @auth
                <button type="button" @mouseenter="open = true" @click="open = !open" class="lux-icon-btn inline-flex" :aria-expanded="open" aria-label="{{ __('messages.ui.account') }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15.75 7a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.75 20.25a7.25 7.25 0 0114.5 0"/></svg>
                </button>
                <div x-show="open" x-transition.opacity x-cloak class="absolute end-0 top-full pt-2 w-56 z-50 text-ink">
                    <div class="bg-white rounded-sm shadow-xl py-2 text-sm">
                        <p class="px-4 pt-1 pb-2 text-xs text-muted truncate">{{ auth()->user()->name }}</p>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 hover:bg-ivory">{{ __('messages.ui.account') }}</a>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 hover:bg-ivory">{{ __('messages.ui.my_orders') }}</a>
                        <a href="{{ route('wishlist.index') }}" class="block px-4 py-2.5 hover:bg-ivory">{{ __('messages.ui.wishlist') }}</a>
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line mt-1 pt-1">
                            @csrf
                            <button type="submit" class="w-full text-start px-4 py-2.5 hover:bg-ivory text-muted">{{ __('messages.ui.sign_out') }}</button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="lux-icon-btn inline-flex" aria-label="{{ __('messages.ui.sign_in') }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15.75 7a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.75 20.25a7.25 7.25 0 0114.5 0"/></svg>
                </a>
                @endauth
            </div>

            <button type="button" onclick="toggleTheme()" class="lux-icon-btn inline-flex" aria-label="{{ __('messages.ui.switch_mode') }}" title="{{ __('messages.ui.switch_mode') }}">
                <svg class="w-6 h-6 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 14.2A8.2 8.2 0 019.8 4 8.2 8.2 0 1020 14.2z"/></svg>
                <svg class="w-6 h-6 hidden dark:block" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 3v1.8M12 19.2V21M3 12h1.8M19.2 12H21M5.6 5.6l1.3 1.3M17.1 17.1l1.3 1.3M5.6 18.4l1.3-1.3M17.1 6.9l1.3-1.3"/></svg>
            </button>

            <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="lux-icon-btn relative inline-flex" aria-label="{{ __('messages.ui.wishlist') }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.5c0-2.35-1.98-4.25-4.42-4.25-1.83 0-3.4 1.06-4.08 2.58-.67-1.52-2.24-2.58-4.07-2.58C5.23 4.25 3.25 6.15 3.25 8.5c0 6.82 8.5 11.25 8.5 11.25s8.5-4.43 8.5-11.25z"/></svg>
                <span id="wishlist-badge-desktop" class="lux-count {{ $navbarWishlistCount > 0 ? '' : 'hidden' }}">{{ $navbarWishlistCount }}</span>
            </a>

            <a href="{{ route('cart.index') }}" class="lux-icon-btn inline-flex relative" aria-label="{{ __('messages.ui.bag') }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5l-1 12H6.25l-1-12zM9 8.25V7a3 3 0 016 0v1.25"/></svg>
                <span id="cart-badge-desktop" class="lux-count {{ $navbarCartCount > 0 ? '' : 'hidden' }}">{{ $navbarCartCount }}</span>
            </a>

            <a href="{{ $switchUrl }}" hreflang="{{ $otherLocale }}" class="hidden lg:inline-flex items-center justify-center min-w-[44px] h-11 px-2 font-bold text-sm hover:opacity-70">{{ $isRtl ? 'EN' : 'عربي' }}</a>
        </div>
    </div>
</header>

{{-- ============ CATEGORY BAR (scrolls away) ============ --}}
<div class="bg-bar text-ink border-b border-line relative z-40">
    <nav x-data x-init="const a = $el.querySelector('.lux-navlink.is-active'); if (a) $el.scrollLeft += a.getBoundingClientRect().left + a.offsetWidth / 2 - innerWidth / 2" class="container-lux flex items-center gap-6 lg:gap-7 overflow-x-auto lg:overflow-visible scrollbar-hide text-[15px]" aria-label="{{ __('messages.ui.categories') }}">
        @if($navCategories->isNotEmpty())
        <div class="hidden lg:block" x-data="{ open: false }" @mouseleave="open = false" @keydown.escape="open = false">
            <button type="button" class="lux-navlink gap-1.5 font-bold" @mouseenter="open = true" @click="open = !open" :aria-expanded="open">
                {{ __('messages.ui.all_categories') }}
                <svg class="w-4 h-4 transition" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
            </button>
            <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute inset-x-0 top-full bg-white text-ink shadow-xl">
                <div class="container-lux py-6 flex flex-wrap gap-x-6 gap-y-5">
                    @foreach($navCategories as $cat)
                    <a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="w-28 text-center text-sm hover:underline underline-offset-4">
                        @if($cat['cover'])<img src="{{ $cat['cover'] }}" alt="" loading="lazy" class="mx-auto mb-2 w-24 h-24 rounded-[34px] object-cover object-top bg-ivory-200">@endif
                        {{ $catName($cat) }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        <a href="{{ route('products.index', ['filter' => 'new']) }}" class="lux-navlink {{ $currentFilter === 'new' ? 'is-active' : '' }}">{{ __('messages.ui.new_in') }}</a>
        @foreach($navCategories->take(8) as $cat)
        <a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="lux-navlink {{ request('category') === $cat['slug'] ? 'is-active' : '' }}">{{ $catName($cat) }}</a>
        @endforeach
        <a href="{{ route('products.index', ['filter' => 'sale']) }}" class="lux-navlink !text-sale font-bold {{ $currentFilter === 'sale' ? 'is-active' : '' }}">{{ __('messages.ui.offers') }}</a>
    </nav>
</div>

{{-- ============ MOBILE DRAWER ============ --}}
<div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-[60] lg:hidden" role="dialog" aria-modal="true" @keydown.escape.window="mobileMenuOpen = false">
    <div class="absolute inset-0 bg-black/50" @click="mobileMenuOpen = false"
         x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
    <aside class="absolute inset-y-0 start-0 w-[86%] max-w-sm bg-white flex flex-col"
           x-show="mobileMenuOpen"
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="{{ $isRtl ? 'translate-x-full' : '-translate-x-full' }}" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="{{ $isRtl ? 'translate-x-full' : '-translate-x-full' }}">
        <div class="flex items-center justify-between h-14 px-5 bg-bar text-ink border-b border-line">
            @include('partials.site-logo', ['imageClass' => 'h-9', 'wordClass' => 'h-[26px]'])
            <button type="button" @click="mobileMenuOpen = false" class="w-11 h-11 -me-2.5 inline-flex items-center justify-center" aria-label="{{ __('messages.ui.close') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto">
            @if($navCategories->isNotEmpty())
            <div class="px-5 py-4 border-b border-line">
                <p class="eyebrow mb-2">{{ __('messages.ui.categories') }}</p>
                @foreach($navCategories as $cat)
                <a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="flex items-center gap-3 py-1.5 text-[15px]">@if($cat['cover'])<img src="{{ $cat['cover'] }}" alt="" loading="lazy" class="w-12 h-12 rounded-2xl object-cover object-top bg-ivory-200">@endif{{ $catName($cat) }}</a>
                @endforeach
            </div>
            @endif
            <nav class="px-5 py-4 border-b border-line">
                @foreach($navLinks as $link)
                <a href="{{ $link['href'] }}" class="flex items-center justify-between py-3 text-[15px] font-medium">{{ $link['label'] }}<span class="text-muted-300 rtl:rotate-180">›</span></a>
                @endforeach
                <a href="{{ route('products.index', ['filter' => 'sale']) }}" class="flex items-center justify-between py-3 text-[15px] font-medium text-sale">{{ __('messages.ui.offers') }}<span class="text-muted-300 rtl:rotate-180">›</span></a>
            </nav>
            <div class="px-5 py-4 space-y-1 text-[15px]">
                @auth
                <a href="{{ route('profile.edit') }}" class="block py-2.5">{{ __('messages.ui.account') }}</a>
                <a href="{{ route('orders.index') }}" class="block py-2.5">{{ __('messages.ui.my_orders') }}</a>
                <a href="{{ route('wishlist.index') }}" class="block py-2.5">{{ __('messages.ui.wishlist') }}</a>
                @endauth
                <a href="{{ $switchUrl }}" class="flex items-center gap-2 py-2.5" hreflang="{{ $otherLocale }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zm0 0c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3 7.5 7.03 7.5 12s2.015 9 4.5 9zM3.5 9h17M3.5 15h17"/></svg>
                    {{ $isRtl ? 'English' : 'العربية' }}
                </a>
            </div>
        </div>
        <div class="p-5 border-t border-line">
            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-outline w-full">{{ __('messages.ui.sign_out') }}</button>
            </form>
            @else
            <a href="{{ route('login') }}" class="btn-primary w-full">{{ __('messages.ui.sign_in') }}</a>
            @if(Route::has('register.selection'))
            <a href="{{ route('register.selection') }}" class="mt-2 btn-outline w-full">{{ __('messages.ui.create_account') }}</a>
            @endif
            @endauth
        </div>
    </aside>
</div>
