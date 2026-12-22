<!DOCTYPE html>
<html lang="{{ app()->getLocale() == "en" ? "en" : "ar" }}" dir="{{ app()->getLocale() == "en" ? "ltr" : "rtl" }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};</script>

    @php
        $defaultTitle = 'Style Masr — ' . __('messages.site_tagline');
        $defaultDescription = __('messages.ui.footer_about');
    @endphp
    <title>@yield('title', $defaultTitle)</title>
    <meta name="description" content="@yield('description', $defaultDescription)">
    <meta name="theme-color" content="#FFFFFF">
    <script>
    // Before the first paint: the customer's own choice, otherwise the device's setting
    (function () {
        var saved = null, device = window.matchMedia('(prefers-color-scheme: dark)');
        try { saved = localStorage.getItem('sm_mode'); } catch (e) {}
        window.applyTheme = function (dark) {
            document.documentElement.classList.toggle('dark', dark);
            document.querySelector('meta[name="theme-color"]').content = dark ? '#0A0A0A' : '#FFFFFF';
        };
        window.applyTheme(saved ? saved === 'dark' : device.matches);
        if (!saved && device.addEventListener) device.addEventListener('change', function (e) {
            try { if (localStorage.getItem('sm_mode')) return; } catch (x) {}
            window.applyTheme(e.matches);
        });
    })();
    </script>
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="ar" href="{{ route('language.switch', ['locale' => 'ar', 'redirect' => url()->current()]) }}">
    <link rel="alternate" hreflang="en" href="{{ route('language.switch', ['locale' => 'en', 'redirect' => url()->current()]) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    <!-- Open Graph / Social Media Meta Tags for WhatsApp & Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $defaultTitle)">
    <meta property="og:description" content="@yield('description', $defaultDescription)">
    <meta property="og:image" content="@yield('og_image', asset('storage/banners/hero_banner.png'))">
    <meta property="og:site_name" content="Style Masr">
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_EG' : 'en_US' }}">
    
    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $defaultTitle)">
    <meta name="twitter:description" content="@yield('description', $defaultDescription)">
    <meta name="twitter:image" content="@yield('og_image', asset('storage/banners/hero_banner.png'))">

    <!-- Manifest -->
    <link rel="manifest" href="{{ route('pwa.manifest') }}">

    @php
    $favicon = \App\Models\Setting::get('favicon');
    $currentRoute = request()->route() ? request()->route()->getName() : '';
        $currentCart = app(\App\Services\CartService::class)->findCart();
        $navbarCartCount = $currentCart ? (int) $currentCart->items()->sum('quantity') : 0;
        $navbarWishlistCount = auth()->check() ? (int) auth()->user()->wishlists()->count() : 0;
@endphp

    @if($favicon)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    <link rel="shortcut icon" href="{{ asset('storage/' . $favicon) }}">
    @else
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192x192.png') }}?v=2">
    @endif

    <!-- Apple Touch Icons (iOS Home Screen) -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}?v=3">
    <meta name="apple-mobile-web-app-title" content="Style Masr">

    <!-- Fonts: Almarai (Arabic), Figtree (Latin), Montserrat 900 (wordmark only) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Figtree:wght@400;500;600;700;800&family=Montserrat:wght@900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Colours for both modes live in resources/css/app.css */
        :root {
            --safe-area-top: env(safe-area-inset-top, 0px);
            --safe-area-bottom: env(safe-area-inset-bottom, 0px);
            --safe-area-left: env(safe-area-inset-left, 0px);
            --safe-area-right: env(safe-area-inset-right, 0px);
        }

        body {
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        /* RTL Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }

        /* Custom selection */
        ::selection { background: var(--gold); color: rgb(var(--c-paper)); }

        /* App-like page entrance — kept subtle to avoid flicker */
        @keyframes appFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        main { animation: appFadeIn 0.2s ease-out; }

        /* Smooth scrolling */
        html { scroll-behavior: smooth; }

        /* Splash screen animation */
        @keyframes splashFadeIn {
            0% { opacity: 0; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes splashTextIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes splashDeco {
            0% { opacity: 0; }
            100% { opacity: 0.3; }
        }
        .splash-logo { animation: splashFadeIn 0.8s cubic-bezier(0.215, 0.61, 0.355, 1) forwards; }
        .splash-text { animation: splashTextIn 0.6s ease-out 0.3s both; }
        .splash-deco { animation: splashDeco 0.6s ease-out 0.1s both; }

        /* Badge pulse */
        @keyframes badgePulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }
        .badge-pulse { animation: badgePulse 0.4s ease-in-out; }

        /* Mobile announcement marquee (RTL) — content is duplicated so -50% loops seamlessly */
        @keyframes marqueeRtl {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee-rtl {
            animation: marqueeRtl 18s linear infinite;
            will-change: transform;
        }
        .animate-marquee-rtl:hover { animation-play-state: paused; }

        /* Bottom navigation */
        @media (max-width: 767px) {
            body { padding-bottom: calc(56px + var(--safe-area-bottom)); }
            main { min-height: calc(100vh - 56px - var(--safe-area-bottom)); }
            footer { padding-bottom: calc(1rem + var(--safe-area-bottom)); }
            .desktop-only { display: none !important; }
        }
        @media (min-width: 768px) {
            .mobile-only { display: none !important; }
        }

        .bottom-nav-item {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: var(--text-hint);
            transition: color 0.15s ease;
            position: relative;
        }
        .bottom-nav-item.active { color: var(--gold); }
        .bottom-nav-item:active { transform: scale(0.9); transition: transform 0.1s; }

        /* Hero slider */
        .hero-slide { -webkit-tap-highlight-color: rgba(0,0,0,0); }
        .slider-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #D4D4D4;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .slider-dot.active {
            width: 24px;
            border-radius: 3px;
            background: var(--gold);
        }

        /* Flash sale countdown */
        .countdown-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            background: var(--black-primary);
            color: rgb(var(--c-paper));
            border-radius: 4px;
            font-family: 'Poppins', monospace;
            font-size: 14px;
            font-weight: 700;
            padding: 0 3px;
        }
        .countdown-sep {
            color: var(--text-secondary);
            font-weight: 700;
            margin: 0 2px;
        }

        /* Category circle */
        .cat-circle {
            width: 64px; height: 64px;
            border-radius: 50%;
            background: #F5F4F0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .cat-circle img {
            width: 100%; height: 100%;
            object-fit: cover;
        }

        /* Product card */
        .product-card {
            background: var(--white-surface);
            border-radius: 0;
            overflow: hidden;
            border: none;
            box-shadow: none;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .product-card .card-img {
            aspect-ratio: 4/5;
            object-fit: cover;
            width: 100%;
            transition: transform 0.4s ease;
        }
        .product-card .discount-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            background: var(--flash-red);
            color: white;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(230,57,70,0.3);
        }
        .product-card .wishlist-btn {
            position: absolute;
            top: 6px;
            left: 6px;
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,0.92);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
            color: #bbb;
            box-shadow: 0 1px 6px rgba(0,0,0,0.08);
        }
        .product-card .wishlist-btn.liked { color: var(--flash-red); background: rgba(230,57,70,0.1); }
        .product-card .wishlist-btn:active { transform: scale(0.85); }
        .product-card .cart-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--black-primary);
            color: rgb(var(--c-paper));
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        .product-card .cart-btn:active { transform: scale(0.9); }
        .product-card .product-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }
        .product-card .product-price {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--black-primary);
        }
        .product-card .product-price-old {
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            color: var(--text-hint);
            text-decoration: line-through;
            margin-left: 6px;
        }
        .product-card .rating-stars {
            display: flex;
            align-items: center;
            gap: 2px;
            font-size: 10px;
            color: #FFB800;
        }
        .product-card .rating-stars .empty { color: #ddd; }
        .product-card .rating-count {
            font-size: 10px;
            color: var(--text-hint);
        }
        @media (min-width: 768px) {
            .product-card:hover {
                box-shadow: none;
                transform: none;
            }
            .product-card:hover .card-img { transform: scale(1.05); }
            .product-card:hover .cart-btn { background: var(--gold); }
        }
        @media (max-width: 767px) {
            .product-card { box-shadow: none; }
            .product-card:active { transform: scale(0.97); transition: transform 0.1s; }
        }

        /* Horizontal scroll containers */
        .scroll-x {
            overflow-x: auto;
            overflow-y: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .scroll-x::-webkit-scrollbar { display: none; }

        /* Filter chip */
        .filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 14px;
            border: 1px solid rgba(26,26,26,0.06);
            border-radius: 20px;
            font-size: 13px;
            color: var(--text-primary);
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .filter-chip.active {
            background: var(--black-primary);
            color: rgb(var(--c-paper));
            border-color: var(--black-primary);
        }
        .filter-chip:active { transform: scale(0.95); }

        /* Wishlist heart */
        .wishlist-btn {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            -webkit-tap-highlight-color: transparent;
        }
        .wishlist-btn.liked { color: var(--gold); }

        /* Toast / notification */
        .toast-container {
            position: fixed;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-width: 360px;
            width: calc(100% - 32px);
            pointer-events: none;
        }

        /* Pull-to-refresh */
        .ptr-indicator {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 50px;
            background: var(--gold-light);
            color: var(--gold);
            font-size: 14px;
            font-weight: 600;
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }
        .ptr-indicator.visible { transform: translateY(0); }
        .ptr-indicator .spinner {
            width: 18px; height: 18px;
            border: 2px solid var(--gold);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Quantity buttons */
        .qty-btn {
            width: 28px; height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gold);
            border-radius: 4px;
            color: var(--gold);
            font-size: 16px;
            cursor: pointer;
            background: transparent;
            transition: all 0.15s;
        }
        .qty-btn:active { background: var(--gold-light); }
        .qty-num {
            min-width: 32px;
            text-align: center;
            font-weight: 600;
        }

        /* Install prompt */
        .install-prompt {
            position: fixed;
            bottom: 72px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            background: var(--gold);
            color: rgb(var(--c-paper));
            padding: 12px 24px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(201,168,76,0.4);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            direction: rtl;
        }
        .install-prompt:active { transform: translateX(-50%) scale(0.96); }

        [x-cloak] { display: none !important; }

        html[dir="ltr"] .fa-arrow-left,
        html[dir="ltr"] .fa-arrow-right {
            transform: scaleX(-1);
        }
    
        html[dir="rtl"] .font-poppins { font-family: Almarai, Figtree, sans-serif; }

        /* ===== Header, tab bar, footer ===== */
        .lux-wordmark { font-family: Montserrat, Figtree, sans-serif; font-weight: 900; font-size: 1.3rem; letter-spacing: .03em; text-transform: uppercase; line-height: 1; white-space: nowrap; color: inherit; }
        @media (min-width: 1024px) { .lux-wordmark { font-size: 1.65rem; } }
        .lux-navlink { display: inline-flex; align-items: center; min-height: 40px; color: rgb(var(--c-ink)); white-space: nowrap; border-bottom: 3px solid transparent; transition: border-color .15s; }
        .lux-navlink:hover, .lux-navlink.is-active { border-color: currentColor; }
        .lux-navlink.is-active { font-weight: 700; }
        .lux-icon-btn { width: 44px; height: 44px; align-items: center; justify-content: center; color: inherit; transition: opacity .15s; }
        .lux-icon-btn:hover { opacity: .7; }
        .lux-count { position: absolute; top: 3px; inset-inline-end: 1px; min-width: 18px; height: 18px; padding: 0 4px; border-radius: 999px; background: #E3002B; color: #fff; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; line-height: 1; }
        .lux-count.hidden { display: none; }
        .lux-tab { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; color: rgb(var(--c-muted)); -webkit-tap-highlight-color: transparent; }
        .lux-tab.is-active { color: rgb(var(--c-ink)); font-weight: 700; }
        .lux-tab .lux-count { top: -6px; inset-inline-end: -10px; }
        .lux-footer-head { color: rgb(var(--c-ink)); font-size: 15px; font-weight: 700; margin-bottom: .9rem; }

        .logo-tile { background: #fff; }

        /* Height of a logo uploaded in the settings */
        @media (min-width: 1024px) {
            .desktop-logo { height: {{ (int) \App\Models\Setting::get('desktop_logo_height') ?: 48 }}px; }
        }
    </style>

    @stack('styles')

    @stack("head")
    </head>
<body class="antialiased @yield('body_bg', 'bg-white') text-ink" x-data="{ mobileMenuOpen: false, searchOpen: false }" :class="(mobileMenuOpen || searchOpen) ? 'overflow-hidden' : ''">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:start-2 focus:z-[100] focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    @include('partials.lux-chrome')

    <!-- Toast / Flash Notifications -->
    @include('partials.toast')

    <!-- Main Content -->
    <main id="main" class="min-h-screen">
        @yield('content')
    </main>

    @include('partials.lux-footer')

    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js').then(function(reg) {
                // Auto-update: activate new SW as soon as it's available
                reg.addEventListener('updatefound', function() {
                    var installing = reg.installing;
                    if (installing) {
                        installing.addEventListener('statechange', function() {
                            if (installing.state === 'installed' && navigator.serviceWorker.controller) {
                                // New version available — take control immediately (no reload prompt)
                                installing.postMessage({ type: 'SKIP_WAITING' });
                            }
                        });
                    }
                });
            }).catch(function(err){
                // ServiceWorker registration failed
            });

            // Claim clients so the new SW controls pages without manual reload
            // Reload only when an older version was in control: on a first visit, or during
            // checkout, a reload would wipe whatever the customer is typing.
            var hadController = !!navigator.serviceWorker.controller;
            navigator.serviceWorker.addEventListener('controllerchange', function() {
                if (hadController && !window.__swNavigating && location.pathname.indexOf('/checkout') !== 0) location.reload();
            });
        });
    }
    </script>

    {{-- App-like Page Transitions --}}
    <script>
    // Page transitions are handled purely by the CSS `main { animation: appFadeIn }`
    // entrance animation on full page loads. Re-triggering it on every link click
    // caused a visible flicker (blink) before navigation, so it was removed.
    </script>


    {{-- PWA Install Prompt Handler --}}
    <script>
    (function() {
        var deferredPrompt = null;
        var installBtn = null;
        var installBar = null;

        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            deferredPrompt = e;

            if (!installBar) {
                installBar = document.createElement('div');
                installBar.style.cssText = 'position:fixed;bottom:76px;left:50%;transform:translateX(-50%);z-index:9999;background:#111;color:#fff;padding:12px 22px;border-radius:8px;font-weight:700;font-size:13px;cursor:pointer;box-shadow:0 12px 30px -12px rgba(0,0,0,.45);display:flex;align-items:center;gap:10px;max-width:90%;white-space:nowrap;';
                installBar.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg> {{ app()->getLocale() === 'ar' ? 'تثبيت التطبيق' : 'Install the app' }}';
                installBar.addEventListener('click', function() {
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        deferredPrompt.userChoice.then(function() {
                            deferredPrompt = null;
                            if (installBar) installBar.remove();
                        });
                    }
                });
                document.body.appendChild(installBar);
            }
        });

        window.addEventListener('appinstalled', function() {
            deferredPrompt = null;
            if (installBar) installBar.remove();
        });
    })();
    </script>

    @stack('scripts')

<script>
function refreshCounts() {
    fetch('/api/counts').then(function(r){return r.json()}).then(function(d){
        var wb=document.getElementById('wishlist-badge-desktop');
        if(wb){wb.textContent=d.wishlist_count||0;wb.classList.toggle('hidden',d.wishlist_count<=0);}
        var wbm=document.getElementById('wishlist-badge-mobile');
        if(wbm){wbm.textContent=d.wishlist_count||0;wbm.classList.toggle('hidden',d.wishlist_count<=0);}
        var cb=document.getElementById('cart-badge-desktop');
        if(cb){cb.textContent=d.cart_count||0;cb.classList.toggle('hidden',d.cart_count<=0);}
        var cm=document.getElementById('cart-badge-mobile');
        if(cm){cm.textContent=d.cart_count||0;cm.classList.toggle('hidden',d.cart_count<=0);}
    });
}
document.addEventListener('wishlist-updated',refreshCounts);
document.addEventListener('cart-updated',refreshCounts);
document.addEventListener('DOMContentLoaded', refreshCounts);

// Global toast for AJAX feedback (add-to-cart / wishlist / etc.)
window.showToast = function (message, type = 'success') {
    let container = document.getElementById('global-toast');
    if (!container) {
        container = document.createElement('div');
        container.id = 'global-toast';
        document.body.appendChild(container);
    }
    const colors = {
        success: 'bg-ink',
        error: 'bg-red-600',
        info: 'bg-blue-600',
    };
    container.className = 'fixed bottom-[144px] md:bottom-20 left-1/2 -translate-x-1/2 z-[9999] px-5 py-3 text-sm font-medium text-white shadow-lg pointer-events-none ' + (colors[type] || colors.success);
    container.style.opacity = '0';
    container.style.transform = 'translate(-50%, 16px)';
    container.textContent = message;
    // Force reflow so the transition from hidden -> visible actually plays
    void container.offsetWidth;
    container.style.transition = 'opacity 300ms ease, transform 300ms ease';
    container.style.opacity = '1';
    container.style.transform = 'translate(-50%, 0)';
    clearTimeout(window.__globalToastT);
    window.__globalToastT = setTimeout(function () {
        container.style.opacity = '0';
        container.style.transform = 'translate(-50%, 16px)';
    }, 3500);
};

// Listen for Alpine-dispatched "toast" events (e.g. product detail page)
document.addEventListener('toast', function (e) {
    const detail = e.detail || {};
    if (window.showToast && detail.message) {
        window.showToast(detail.message, detail.type || 'success');
    }
});

// Shared AJAX add-to-cart (used by product cards / related products)
function addToCartAjax(productId, btn) {
    if (btn) btn.disabled = true;
    const form = document.createElement('form');
    form.action = '{{ route("cart.add") }}';
    form.method = 'POST';
    form.innerHTML = '@csrf<input type="hidden" name="product_id" value="' + productId + '"><input type="hidden" name="quantity" value="1">';
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(form)
    }).then(function(r){return r.json()}).then(function(d){
        document.dispatchEvent(new CustomEvent('cart-updated'));
        if (d.message && window.showToast) window.showToast(d.message);
    }).catch(function(){
        if (window.showToast) window.showToast(@json(__('messages.ui.error_try_again')));
    }).finally(function(){
        if (btn) btn.disabled = false;
    });
}

// Shared AJAX wishlist toggle (used by product cards, home, related products)
function toggleWishlistAjax(productId, btn) {
    if (!window.isAuthenticated) {
        sessionStorage.setItem('pending_wishlist_product', productId);
        sessionStorage.setItem('wishlist_redirect_back', window.location.href);
        window.location.href = '{{ route("login") }}';
        return;
    }
    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({product_id: productId})
        }).then(function(r){return r.json()}).then(function(d){
            if (btn) {
                const added = d.action === 'added';
                btn.classList.toggle('in-wishlist', added);
                btn.classList.toggle('text-red-500', added);
                btn.classList.toggle('border-red-200', added);
                btn.classList.toggle('bg-red-50', added);
                btn.classList.toggle('text-gray-400', !added);
                btn.classList.toggle('liked', added);
                var icon = btn.querySelector('i');
                if (icon) {
                    if (added) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                }
            }
            document.dispatchEvent(new CustomEvent('wishlist-updated'));
            if (d.message && window.showToast) window.showToast(d.message, 'success');
        }).catch(function(){});
}

// Auto-add pending wishlist product after login
document.addEventListener('DOMContentLoaded', function() {
    if (!window.isAuthenticated) return;
    var pendingProductId = sessionStorage.getItem('pending_wishlist_product');
    if (!pendingProductId) return;
    sessionStorage.removeItem('pending_wishlist_product');
    var redirectBack = sessionStorage.getItem('wishlist_redirect_back');
    if (redirectBack) sessionStorage.removeItem('wishlist_redirect_back');

    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({product_id: parseInt(pendingProductId)})
    }).then(function(r){return r.json()}).then(function(d){
        document.dispatchEvent(new CustomEvent('wishlist-updated'));
        if (d.message && window.showToast) window.showToast(d.message, 'success');
    }).catch(function(){});
});
function toggleTheme() {
    var dark = !document.documentElement.classList.contains('dark');
    window.applyTheme(dark);
    try { localStorage.setItem('sm_mode', dark ? 'dark' : 'light'); } catch (e) {}
}
// Global AJAX interceptor for wishlist toggle forms
document.addEventListener('submit', function(e) {
    var form = e.target;
    if (!form || form.dataset.ajaxBound === '1') return;
    var action = form.getAttribute('action') || '';
    if (action.indexOf('wishlist/toggle') === -1) return;

    // Skip if Alpine.js is handling it (product detail page)
    if (form.hasAttribute('data-alpine-form')) return;

    e.preventDefault();
    e.stopPropagation();
    form.dataset.ajaxBound = '1';

    var formData = new FormData(form);
    fetch(action, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || formData.get('_token'), 'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    }).then(function(r){return r.json()}).then(function(d){
        if (d.count !== undefined) {
            document.dispatchEvent(new CustomEvent('wishlist-updated'));
        }
        // Update heart icon visual
        var btn = form.querySelector('button');
        if (btn) {
            if (d.action === 'added') {
                btn.classList.add('text-red-500','border-red-200','bg-red-50');
                btn.classList.remove('text-gray-400');
            } else {
                btn.classList.remove('text-red-500','border-red-200','bg-red-50');
                btn.classList.add('text-gray-400');
            }
        }
    }).catch(function(){}).finally(function(){
        form.dataset.ajaxBound = '0';
    });
}, true);

// Global AJAX interceptor for cart add forms
document.addEventListener('submit', function(e) {
    var form = e.target;
    if (!form || form.dataset.ajaxBound === '1') return;
    var action = form.getAttribute('action') || '';
    if (action.indexOf('cart/add') === -1 && action.indexOf('/cart') === -1) return;
    if (action.indexOf('cart/add') === -1) return;

    // Skip if Alpine.js is handling it
    if (form.hasAttribute('data-alpine-form')) return;
    e.preventDefault();
    e.stopPropagation();
    form.dataset.ajaxBound = '1';

    var formData = new FormData(form);
    fetch(action, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || formData.get('_token'), 'X-Requested-With': 'XMLHttpRequest'},
        body: formData
    }).then(function(r){return r.json()}).then(function(d){
        if (d.cart_count !== undefined || d.success) {
            document.dispatchEvent(new CustomEvent('cart-updated'));
            if (window.showToast) window.showToast(d.message || @json(__('messages.ui.added_to_bag')), 'success');
        }
    }).catch(function(err){
        form.dataset.ajaxBound = '0';
    });
}, true);

// Shared horizontal product carousel (used on home + product detail pages)
function productCarousel() {
    return {
        track: null,
        scrollStep: 230,
        autoInterval: 3000,
        autoTimer: null,
        paused: false,
        isAutoScrolling: false,
        init() {
            this.track = this.$refs.track;
            this.startAuto();
            if (this.track) {
                this.track.addEventListener('mouseenter', () => this.pauseAuto());
                this.track.addEventListener('mouseleave', () => this.resumeAuto());
                this.track.addEventListener('touchstart', () => this.pauseAuto(), { passive: true });
                this.track.addEventListener('touchend', () => this.resumeAuto());
                this.track.addEventListener('scroll', () => {
                    if (!this.isAutoScrolling) this.pauseAuto();
                }, { passive: true });
            }
            setTimeout(() => this.startAuto(), 500);
        },
        startAuto() {
            this.stopAuto();
            if (this.paused) return;
            var self = this;
            this.autoTimer = setInterval(function() {
                if (!self.track) return;
                var atEnd = self.track.scrollLeft + self.track.clientWidth >= self.track.scrollWidth - 1;
                self.isAutoScrolling = true;
                if (atEnd) {
                    self.track.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    self.next(true);
                }
                setTimeout(function() { self.isAutoScrolling = false; }, 600);
            }, this.autoInterval);
        },
        stopAuto() {
            if (this.autoTimer) { clearInterval(this.autoTimer); this.autoTimer = null; }
        },
        pauseAuto() {
            this.paused = true;
            this.stopAuto();
        },
        resumeAuto() {
            this.paused = false;
            this.startAuto();
        },
        prev(auto) {
            if (!this.track) return;
            this.track.scrollBy({ left: this.scrollStep, behavior: 'smooth' });
            if (!auto) this.resumeAuto();
        },
        next(auto) {
            if (!this.track) return;
            this.track.scrollBy({ left: -this.scrollStep, behavior: 'smooth' });
            if (!auto) this.resumeAuto();
        }
    };
}
</script>

</body>
</html>
