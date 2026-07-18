<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale() == "en" ? "en" : "ar"); ?>" dir="<?php echo e(app()->getLocale() == "en" ? "ltr" : "rtl"); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Style Masr - أزياء عصرية للمرأة المصرية'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Style Masr - متجر الأزياء الأول في مصر، اكتشفي أحدث صيحات الموضة والأزياء العصرية بأسعار مناسبة'); ?>">
    <meta name="theme-color" content="#d4af37">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <link rel="alternate" hreflang="ar" href="<?php echo e(route('language.switch', ['locale' => 'ar', 'redirect' => url()->current()])); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e(route('language.switch', ['locale' => 'en', 'redirect' => url()->current()])); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e(url()->current()); ?>">

    <!-- Open Graph / Social Media Meta Tags for WhatsApp & Facebook -->
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'Style Masr - أزياء عصرية للمرأة المصرية'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('description', 'Style Masr - متجر الأزياء الأول في مصر، اكتشفي أحدث صيحات الموضة والأزياء العصرية بأسعار مناسبة'); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('storage/banners/hero_banner.png')); ?>">
    <meta property="og:site_name" content="Style Masr">
    
    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title', 'Style Masr - أزياء عصرية للمرأة المصرية'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('description', 'Style Masr - متجر الأزياء الأول في مصر، اكتشفي أحدث صيحات الموضة والأزياء العصرية بأسعار مناسبة'); ?>">
    <meta name="twitter:image" content="<?php echo $__env->yieldContent('og_image', asset('storage/banners/hero_banner.png')); ?>">

    <!-- Manifest -->
    <link rel="manifest" href="/manifest.json">

    <?php
    $siteLogo = \App\Models\Setting::get('site_logo');
    $favicon = \App\Models\Setting::get('favicon');
    $logoDesktopHeight = \App\Models\Setting::get('desktop_logo_height');
    $currentRoute = request()->route() ? request()->route()->getName() : '';
        $currentCart = auth()->check()
            ? \App\Models\Cart::where('user_id', auth()->id())->first()
            : \App\Models\Cart::where('session_id', session()->getId())->first();
        $navbarCartCount = $currentCart ? (int) $currentCart->items()->sum('quantity') : 0;
        $navbarWishlistCount = auth()->check() ? (int) auth()->user()->wishlists()->count() : 0;
?>

    <?php if($favicon): ?>
    <link rel="icon" type="image/png" href="<?php echo e(asset('storage/' . $favicon)); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('storage/' . $favicon)); ?>">
    <?php else: ?>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <?php endif; ?>

    <!-- Apple Touch Icons (iOS Home Screen) -->
    <link rel="apple-touch-icon" sizes="192x192" href="<?php echo e(asset('images/icon-192x192.png')); ?>">
    <link rel="apple-touch-icon" sizes="384x384" href="<?php echo e(asset('images/icon-384x384.png')); ?>">
    <link rel="apple-touch-icon" sizes="512x512" href="<?php echo e(asset('images/icon-512x512.png')); ?>">
    <meta name="apple-mobile-web-app-title" content="Style Masr">

    <!-- Fonts - Cairo for Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Poppins:wght@400;500;600;700&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        /* === Design Tokens === */
        :root {
            --gold: #C9A84C;
            --gold-light: #FFF9EC;
            --gold-hover: #A88A3A;
            --black-primary: #1A1A1A;
            --white-surface: #FFFFFF;
            --off-white-card: #F9F8F5;
            --border-color: #E8E6E2;
            --border-light: #F0EFEB;
            --text-primary: #1A1A1A;
            --text-secondary: #6B6B6B;
            --text-hint: #B0AEAA;
            --flash-red: #E63946;
            --success-green: #2D6A4F;
            --teal: #1A7A6E;
            --safe-area-top: env(safe-area-inset-top, 0px);
            --safe-area-bottom: env(safe-area-inset-bottom, 0px);
            --safe-area-left: env(safe-area-inset-left, 0px);
            --safe-area-right: env(safe-area-inset-right, 0px);
        }

        body { font-family: 'Cairo', sans-serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }

        body {
            background-color: var(--white-surface);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        /* RTL Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }

        /* Custom selection */
        ::selection { background: var(--gold); color: white; }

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

        /* Bottom navigation */
        @media (max-width: 767px) {
            body { padding-bottom: calc(56px + var(--safe-area-bottom)); }
            main { padding-top: 56px; min-height: calc(100vh - 56px - var(--safe-area-bottom)); }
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
            color: white;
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
            border-radius: 16px;
            overflow: hidden;
            border: none;
            box-shadow: 0 2px 12px -2px rgba(0,0,0,0.06);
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
            color: white;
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
                box-shadow: 0 16px 40px -8px rgba(201,168,76,0.18);
                transform: translateY(-4px);
            }
            .product-card:hover .card-img { transform: scale(1.05); }
            .product-card:hover .cart-btn { background: var(--gold); }
        }
        @media (max-width: 767px) {
            .product-card { box-shadow: 0 2px 12px -2px rgba(0,0,0,0.06); }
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
            color: white;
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
            background: rgba(201, 168, 76, 0.08);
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
            color: white;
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
    
        html[dir="ltr"] body, html[dir="ltr"] * { font-family: 'Poppins', 'Lato', sans-serif; }
        html[dir="rtl"] body, html[dir="rtl"] * { font-family: 'Cairo', sans-serif; }

        /* Desktop logo height from settings */
        @media (min-width: 768px) {
            .desktop-logo { height: <?php echo e($logoDesktopHeight ?: 48); ?>px; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>

    <?php echo $__env->yieldPushContent("head"); ?>
    </head>
<body class="antialiased" x-data="{ mobileMenuOpen: false, showSplash: false }">

    
    <div x-show="showSplash"
         x-init="if (!localStorage.getItem('splash_seen')) { showSplash = true; setTimeout(() => { showSplash = false; localStorage.setItem('splash_seen', '1'); }, 2500); }"
         x-transition:leave="transition-opacity duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[99999] bg-white flex flex-col items-center justify-center" x-cloak>
        <div class="splash-deco absolute top-0 left-0 w-32 h-32 border-t-4 border-l-4 border-[#C9A84C] opacity-20 rounded-tr-full"></div>
        <div class="splash-deco absolute top-0 right-0 w-24 h-24 border-t-4 border-r-4 border-[#C9A84C] opacity-20 rounded-tl-full"></div>
        <div class="splash-deco absolute bottom-0 left-0 w-24 h-24 border-b-4 border-l-4 border-[#C9A84C] opacity-20 rounded-br-full"></div>

        <!-- Logo -->
        <div class="splash-logo flex flex-col items-center">
            <div class="w-20 h-20 rounded-full bg-[#FFF9EC] flex items-center justify-center mb-5">
                <img src="<?php echo e($favicon ? asset('storage/' . $favicon) : asset('favicon.ico')); ?>" alt="Style Masr" class="w-12 h-12 object-contain">
            </div>
            <div class="text-center">
                <span class="font-poppins text-3xl font-bold">
                    <span style="color:#1A1A1A">Style</span><span style="color:#C9A84C">Masr</span>
                </span>
            </div>
            <p class="splash-text text-sm mt-2" style="color:#8A8880; font-weight:300;">شباكة مصرية، بجودة عالمية</p>
        </div>
        <div class="splash-deco absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2">
            <span class="w-1.5 h-1.5 rounded-full" style="background:#C9A84C; opacity:0.5;"></span>
            <span class="w-1.5 h-1.5 rounded-full" style="background:#C9A84C; opacity:0.3;"></span>
            <span class="w-1.5 h-1.5 rounded-full" style="background:#C9A84C; opacity:0.5;"></span>
        </div>
    </div>

    
    <div class="desktop-only bg-[#1A1A1A] text-white text-xs py-1.5">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <span><i class="fas fa-truck me-1" style="color:#C9A84C;"></i> <?php echo e(__("messages.shipping.free_shipping")); ?></span>
            <div class="flex gap-4">
                <a href="tel:+201234567890" class="hover:opacity-80"><i class="fas fa-phone me-1"></i>01234567890</a>
                <a href="mailto:info@stylemasr.com" class="hover:opacity-80"><i class="fas fa-envelope me-1"></i>info@stylemasr.com</a>
                
            </div>
        </div>
    </div>

    
    <div class="md:hidden bg-[#1A1A1A] text-white text-[11px] py-1.5 overflow-hidden">
        <div class="flex whitespace-nowrap animate-marquee-rtl">
            <span class="mx-6"><i class="fas fa-truck me-1.5" style="color:#C9A84C;"></i>شحن مجاني فوق 500 ج.م</span>
            <span class="mx-6"><i class="fas fa-tag me-1.5" style="color:#C9A84C;"></i>خصم 15% على أول طلب</span>
            <span class="mx-6"><i class="fas fa-undo me-1.5" style="color:#C9A84C;"></i>إرجاع مجاني خلال 14 يوم</span>
            <span class="mx-6"><i class="fas fa-lock me-1.5" style="color:#C9A84C;"></i>دفع آمن 100%</span>
            <span class="mx-6"><i class="fas fa-truck me-1.5" style="color:#C9A84C;"></i>شحن مجاني فوق 500 ج.م</span>
            <span class="mx-6"><i class="fas fa-tag me-1.5" style="color:#C9A84C;"></i>خصم 15% على أول طلب</span>
            <span class="mx-6"><i class="fas fa-undo me-1.5" style="color:#C9A84C;"></i>إرجاع مجاني خلال 14 يوم</span>
            <span class="mx-6"><i class="fas fa-lock me-1.5" style="color:#C9A84C;"></i>دفع آمن 100%</span>
        </div>
    </div>

    
    <header class="md:hidden fixed top-[28px] left-0 right-0 z-50 bg-white/90 backdrop-blur-md transition-shadow duration-300 border-b border-gray-100"
            x-data="{ scrolled: false, searchOpen: false }"
            @scroll.window="scrolled = window.scrollY > 20"
            :class="scrolled ? 'shadow-sm' : ''">
        <div class="px-4 h-[60px] flex items-center justify-between relative">
            <div class="flex items-center">
                <button @click="mobileMenuOpen = true"
                        class="w-10 h-10 flex items-center justify-center rounded-full active:bg-gray-100 transition duration-150 text-gray-800"
                        aria-label="<?php echo e(__("messages.common.menu")); ?>">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M3 6h18M3 18h18"/>
                    </svg>
                </button>
            </div>
            
            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center">
                    <?php if($siteLogo): ?>
                    <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="Style Masr" class="h-8 w-auto">
                    <?php else: ?>
                    <span class="font-poppins text-xl font-bold tracking-tight">
                        <span style="color:#1A1A1A;">Style</span><span style="color:#C9A84C;">Masr</span>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
            <div class="flex items-center gap-0.5">
                
                <?php if(app()->getLocale() == "ar"): ?>
                <a href="<?php echo e(route('language.switch', "en")); ?>" class="w-10 h-10 flex items-center justify-center rounded-full active:bg-gray-100 transition duration-150 text-gray-800 text-[11px] font-bold tracking-wide" aria-label="English">EN</a>
                <?php else: ?>
                <a href="<?php echo e(route('language.switch', "ar")); ?>" class="w-10 h-10 flex items-center justify-center rounded-full active:bg-gray-100 transition duration-150 text-gray-800 text-[11px] font-bold tracking-wide" aria-label="العربية">AR</a>
                <?php endif; ?>
                <button @click="searchOpen = !searchOpen; if(searchOpen) { $nextTick(() => document.getElementById('mobileSearchInput')?.focus()); }"
                        class="w-10 h-10 flex items-center justify-center rounded-full active:bg-gray-100 transition duration-150 text-gray-800"
                        aria-label="<?php echo e(__("messages.common.search")); ?>">
                    <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </button>
            </div>
        </div>
        
        
        <div x-show="searchOpen"
             x-transition:enter="transition-all duration-300 ease-out"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition-all duration-200 ease-in"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="px-4 pb-4 border-t border-gray-100 pt-3 mt-1 bg-white">
            <form action="<?php echo e(route('products.index')); ?>" method="GET">
                <div class="relative">
                    <input id="mobileSearchInput"
                           type="text" name="search" placeholder="<?php echo e(__("messages.common.search_placeholder")); ?>"
                           class="w-full h-11 px-4 ps-11 rounded-full text-sm border border-gray-200 bg-gray-50 focus:bg-white focus:border-[#C9A84C] focus:ring-1 focus:ring-[#C9A84C] transition-all duration-200 shadow-inner">
                    <button type="submit" class="absolute start-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </header>

    
    <header class="hidden md:block bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <div class="flex items-center gap-2 md:gap-4">
                    <button @click="mobileMenuOpen = true" class="md:hidden text-gray-700 hover:text-primary-500 focus:outline-none">
                        <i class="fas fa-bars text-lg md:text-xl"></i>
                    </button>
                    <div class="flex-shrink-0">
                        <a href="<?php echo e(route('home')); ?>" class="block">
                            <?php if($siteLogo): ?>
                            <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="Style Masr" class="h-10 w-auto desktop-logo">
                            <?php else: ?>
                            <span class="text-lg md:text-2xl font-bold text-black whitespace-nowrap">
                                Style <span class="text-[#C9A84C]">Masr</span>
                            </span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex flex-1 max-w-xl mx-8">
                    <form action="<?php echo e(route('products.index')); ?>" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="search"
                                   placeholder="<?php echo e(__("messages.common.search_placeholder") ?? "ابحثي عن المنتجات..."); ?>"
                                   class="w-full px-4 py-2 ps-10 input-field rounded-full">
                            <button type="submit" class="absolute start-3 top-1/2 -translate-y-1/2">
                                <i class="fas fa-search text-gray-400"></i>
                            </button>
                        </div>
                    </form>
                </div>
                <div class="flex items-center gap-2 md:gap-6">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('wishlist.index')); ?>" class="relative hover:text-[#C9A84C]">
                            <i class="fas fa-heart text-lg md:text-xl"></i>
                            <span id="wishlist-badge-desktop" class="absolute -top-2 -start-2 bg-[#C9A84C] text-white text-[10px] md:text-xs rounded-full w-4 h-4 md:w-5 md:h-5 flex items-center justify-center <?php echo e($navbarWishlistCount > 0 ? '' : 'hidden'); ?>">
                                <?php echo e($navbarWishlistCount); ?>

                            </span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="hover:text-[#C9A84C]">
                            <i class="fas fa-heart text-lg md:text-xl"></i>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route("language.switch", app()->getLocale() == "ar" ? "en" : "ar")); ?>" class="hover:text-[#C9A84C] flex items-center gap-1">
                        <i class="fas fa-globe text-lg md:text-xl"></i>
                        <span class="text-xs font-semibold"><?php echo e(app()->getLocale() == "ar" ? "EN" : "AR"); ?></span>
                    </a>

                    <a href="<?php echo e(route('cart.index')); ?>" class="relative hover:text-[#C9A84C]">
                        <i class="fas fa-shopping-bag text-lg md:text-xl"></i>
                        <span id="cart-badge-desktop" class="absolute -top-2 -start-2 bg-[#C9A84C] text-white text-[10px] md:text-xs rounded-full w-4 h-4 md:w-5 md:h-5 flex items-center justify-center <?php echo e($navbarCartCount > 0 ? '' : 'hidden'); ?>">
                            <?php echo e($navbarCartCount); ?>

                        </span>
                    </a>

                    <?php if(auth()->guard()->check()): ?>
                        <div class="relative group">
                            <button class="hover:text-[#C9A84C] flex items-center gap-2">
                                <i class="fas fa-user text-lg md:text-xl"></i>
                                <span class="hidden lg:inline"><?php echo e(auth()->user()->name); ?></span>
                            </button>
                            <div class="absolute start-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 hidden group-hover:block border border-gray-100">
                                <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 hover:bg-gray-100"><?php echo e(__("messages.auth.profile")); ?></a>
                                <a href="<?php echo e(route('orders.index')); ?>" class="block px-4 py-2 hover:bg-gray-100"><?php echo e(__("messages.orders.title")); ?></a>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="block w-full text-right px-4 py-2 hover:bg-gray-100"><?php echo e(__("messages.auth.logout")); ?></button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="hover:text-[#C9A84C]">
                            <i class="fas fa-user text-lg md:text-xl"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <nav class="border-t border-gray-100 py-3 overflow-x-auto scrollbar-hide" style="scrollbar-width:none;">
                <?php
                    $currentCat = request('category');
                    $currentSortNav = request('sort');
                    $currentFilter = request('filter');
                    $isHome = request()->routeIs('home');
                    $isProducts = request()->routeIs('products.index') && !$currentCat && !$currentSortNav && !$currentFilter;
                ?>
                <ul class="flex items-center justify-center gap-2 px-4 flex-nowrap">
                    <li><a href="<?php echo e(route('home')); ?>"
                           class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200 block
                                  <?php echo e($isHome ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-[#FFF9EC] hover:text-[#C9A84C]'); ?>"><?php echo e(__("messages.nav.home")); ?></a></li>
                    <li><a href="<?php echo e(route('products.index')); ?>"
                           class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200 block
                                  <?php echo e($isProducts ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-[#FFF9EC] hover:text-[#C9A84C]'); ?>"><?php echo e(__("messages.nav.products")); ?></a></li>
                    <li><a href="<?php echo e(route('products.index', ['filter' => 'new'])); ?>"
                           class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200 block
                                  <?php echo e($currentFilter === 'new' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-[#FFF9EC] hover:text-[#C9A84C]'); ?>"><?php echo e(__("messages.nav.new_arrivals")); ?></a></li>
                    <li><a href="<?php echo e(route('products.index', ['sort' => 'popular'])); ?>"
                           class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200 block
                                  <?php echo e($currentSortNav === 'popular' ? 'bg-[#1A1A1A] text-white' : 'text-gray-600 hover:bg-[#FFF9EC] hover:text-[#C9A84C]'); ?>"><?php echo e(__("messages.nav.bestsellers")); ?></a></li>
                    <li><a href="<?php echo e(route('products.index', ['filter' => 'sale'])); ?>"
                           class="whitespace-nowrap px-4 py-1.5 rounded-full text-sm font-semibold transition-all duration-200 block
                                  <?php echo e($currentFilter === 'sale' ? 'bg-red-600 text-white' : 'text-red-600 hover:bg-red-50 border border-red-200'); ?>">🔥 <?php echo e(__("messages.nav.sale")); ?></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen" 
         class="fixed inset-0 bg-black bg-opacity-50 z-50 md:hidden"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false" x-cloak>
    </div>

    <!-- Mobile Menu Sidebar -->
    <div x-show="mobileMenuOpen"
         class="fixed inset-y-0 right-0 max-w-xs w-full bg-white z-50 shadow-xl flex flex-col md:hidden"
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full" x-cloak>
         
        <div class="flex items-center justify-between p-4 border-b">
            <?php if($siteLogo): ?>
            <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="Style Masr" class="h-8 w-auto">
            <?php else: ?>
            <span class="text-xl font-bold text-black">Style <span class="text-primary-500">Masr</span></span>
            <?php endif; ?>
            <button @click="mobileMenuOpen = false" class="text-gray-500 hover:text-red-500 focus:outline-none p-2">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="overflow-y-auto flex-1">
            <ul class="flex flex-col py-2 font-semibold text-gray-800">
                <li><a href="<?php echo e(route('home')); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-primary-500 border-b border-gray-100"><?php echo e(__("messages.nav.home")); ?></a></li>
                <li><a href="<?php echo e(route('products.index')); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-primary-500 border-b border-gray-100"><?php echo e(__("messages.nav.products")); ?></a></li>
                <li><a href="<?php echo e(route('products.index', ['category' => 'new-arrivals'])); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-primary-500 border-b border-gray-100"><?php echo e(__("messages.nav.new_arrivals")); ?></a></li>
                <li><a href="<?php echo e(route('products.index', ['category' => 'bestsellers'])); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-primary-500 border-b border-gray-100"><?php echo e(__("messages.nav.bestsellers")); ?></a></li>
                <li><a href="<?php echo e(route('products.index', ['category' => 'sale'])); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-red-600 border-b border-gray-100 text-red-600"><?php echo e(__("messages.nav.sale")); ?></a></li>
                <?php if(auth()->guard()->check()): ?>
                <li><a href="<?php echo e(route('wishlist.index')); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-primary-500 border-b border-gray-100"><i class="fas fa-heart text-gray-400 me-2"></i><?php echo e(__("messages.wishlist.title")); ?></a></li>
                <li><a href="<?php echo e(route('orders.index')); ?>" class="block px-6 py-3 hover:bg-gray-50 hover:text-[#C9A84C] border-b border-gray-100"><i class="fas fa-box text-gray-400 me-2"></i><?php echo e(__("messages.orders.title")); ?></a></li>
                <?php endif; ?>
            </ul>
        </div>
        
<div class="p-4 border-t bg-gray-50">
            <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center text-white shrink-0">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="overflow-hidden">
                        <p class="font-semibold truncate"><?php echo e(auth()->user()->name); ?></p>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="text-sm text-gray-500 hover:text-primary-500"><?php echo e(__("messages.auth.profile")); ?></a>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full bg-gray-200 text-gray-800 py-2 rounded-md font-semibold hover:bg-gray-300 transition"><?php echo e(__("messages.auth.logout")); ?></button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="block w-full btn-primary block text-center mb-2"><?php echo e(__("messages.auth.login")); ?></a>
                <?php if(Route::has('register')): ?>
                    <a href="<?php echo e(route('register.selection')); ?>" class="block w-full border border-primary-500 text-primary-500 text-center py-2 rounded-md font-semibold hover:bg-yellow-50 transition"><?php echo e(__("messages.auth.register")); ?></a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <!-- End Mobile Menu Sidebar -->

    <!-- Toast / Flash Notifications -->
    <?php echo $__env->make('partials.toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <main class="min-h-screen">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-lg border-t border-gray-200 md:hidden pb-[var(--safe-area-bottom)]"
         aria-label="التنقل السفلي">
        <div class="flex items-center justify-around h-16">
            <!-- Home -->
            <a href="<?php echo e(route('home')); ?>"
               class="flex flex-col items-center justify-center w-full h-full text-gray-400 hover:text-[#1A1A1A] <?php echo e($currentRoute === 'home' ? 'text-[#1A1A1A]' : ''); ?> transition-colors relative">
               <svg class="w-6 h-6 mb-1" fill="<?php echo e($currentRoute === 'home' ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24" stroke-width="<?php echo e($currentRoute === 'home' ? '0' : '1.5'); ?>">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
               </svg>
               <span class="text-[10px] font-semibold <?php echo e($currentRoute === 'home' ? 'text-[#1A1A1A]' : 'font-medium'); ?>"><?php echo e(__("messages.nav.home")); ?></span>
            </a>

            <!-- Cart -->
            <a href="<?php echo e(route('cart.index')); ?>"
               class="flex flex-col items-center justify-center w-full h-full text-gray-400 hover:text-[#1A1A1A] <?php echo e(in_array($currentRoute, ['cart.index', 'checkout.index', 'checkout.success']) ? 'text-[#1A1A1A]' : ''); ?> transition-colors relative">
                <div class="relative">
                    <svg class="w-6 h-6 mb-1" fill="<?php echo e(in_array($currentRoute, ['cart.index', 'checkout.index', 'checkout.success']) ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24" stroke-width="<?php echo e(in_array($currentRoute, ['cart.index', 'checkout.index', 'checkout.success']) ? '0' : '1.5'); ?>">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                    </svg>
                    <span id="cart-badge-mobile" class="absolute -top-1.5 -right-2 bg-[#C9A84C] text-white text-[9px] font-bold rounded-full min-w-[16px] h-4 flex items-center justify-center px-1 shadow-sm border border-white <?php echo e($navbarCartCount > 0 ? '' : 'hidden'); ?>">
                        <?php echo e($navbarCartCount); ?>

                    </span>
                </div>
                <span class="text-[10px] font-semibold <?php echo e(in_array($currentRoute, ['cart.index', 'checkout.index', 'checkout.success']) ? 'text-[#1A1A1A]' : 'font-medium'); ?>"><?php echo e(__("messages.cart.title")); ?></span>
            </a>

            <!-- Wishlist -->
            <a href="<?php echo e(route('wishlist.index')); ?>"
               class="flex flex-col items-center justify-center w-full h-full text-gray-400 hover:text-[#1A1A1A] <?php echo e($currentRoute === 'wishlist.index' ? 'text-[#1A1A1A]' : ''); ?> transition-colors relative">
               <div class="relative">
                   <svg class="w-6 h-6 mb-1" fill="<?php echo e($currentRoute === 'wishlist.index' ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24" stroke-width="<?php echo e($currentRoute === 'wishlist.index' ? '0' : '1.5'); ?>">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                   </svg>
                    <span id="wishlist-badge-mobile" class="absolute -top-1.5 -right-2 bg-[#C9A84C] text-white text-[9px] font-bold rounded-full min-w-[16px] h-4 flex items-center justify-center px-1 shadow-sm border border-white <?php echo e($navbarWishlistCount > 0 ? '' : 'hidden'); ?>">
                        <?php echo e($navbarWishlistCount); ?>

                    </span>
               </div>
               <span class="text-[10px] font-semibold <?php echo e($currentRoute === 'wishlist.index' ? 'text-[#1A1A1A]' : 'font-medium'); ?>"><?php echo e(__("messages.wishlist.title")); ?></span>
            </a>

            <!-- Profile / Login -->
            <?php $profileActive = in_array($currentRoute, ['profile.edit', 'profile.show', 'login', 'register.selection']); ?>
            <a href="<?php echo e(auth()->check() ? route('profile.edit') : route('login')); ?>"
               class="flex flex-col items-center justify-center w-full h-full text-gray-400 hover:text-[#1A1A1A] <?php echo e($profileActive ? 'text-[#1A1A1A]' : ''); ?> transition-colors relative">
               <svg class="w-6 h-6 mb-1" fill="<?php echo e($profileActive ? 'currentColor' : 'none'); ?>" stroke="currentColor" viewBox="0 0 24 24" stroke-width="<?php echo e($profileActive ? '0' : '1.5'); ?>">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
               </svg>
               <span class="text-[10px] font-semibold <?php echo e($profileActive ? 'text-[#1A1A1A]' : 'font-medium'); ?>"><?php echo e(auth()->check() ? __("messages.auth.profile") : __("messages.auth.login")); ?></span>
            </a>
        </div>
    </nav>
    

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <?php if($siteLogo): ?>
                        <img src="<?php echo e(asset('storage/' . $siteLogo)); ?>" alt="Style Masr" class="h-10 w-auto brightness-0 invert">
                        <?php else: ?>
                        Style <span class="text-primary-500">Masr</span>
                        <?php endif; ?>
                    </h3>
                    <p class="text-gray-400 text-sm">
                        <?php echo e(__("messages.footer.about")); ?>

                    </p>
                    <div class="flex gap-4 mt-4">
                        <a href="<?php echo e(\App\Models\Setting::get('facebook_url', '#')); ?>" target="_blank" class="text-gray-400 hover:text-primary-500"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo e(\App\Models\Setting::get('instagram_url', '#')); ?>" target="_blank" class="text-gray-400 hover:text-primary-500"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo e(\App\Models\Setting::get('tiktok_url', '#')); ?>" target="_blank" class="text-gray-400 hover:text-primary-500"><i class="fab fa-tiktok"></i></a>
                        <a href="<?php echo e(\App\Models\Setting::get('whatsapp_url', '#')); ?>" target="_blank" class="text-gray-400 hover:text-primary-500"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="font-bold mb-4"><?php echo e(__("messages.footer.quick_links")); ?></h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-primary-500"><?php echo e(__("messages.footer.about_us")); ?></a></li>
                        <li><a href="#" class="hover:text-primary-500"><?php echo e(__("messages.footer.contact_us")); ?></a></li>
                        <li><a href="<?php echo e(route('page.show', 'privacy-policy')); ?>" class="hover:text-primary-500"><?php echo e(__("messages.footer.privacy")); ?></a></li>
                        <li><a href="<?php echo e(route('page.show', 'terms-and-conditions')); ?>" class="hover:text-primary-500"><?php echo e(__("messages.footer.terms")); ?></a></li>
                        <li><a href="<?php echo e(route('page.show', 'return-policy')); ?>" class="hover:text-primary-500">سياسة الإرجاع</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h4 class="font-bold mb-4"><?php echo e(__("messages.footer.customer_service")); ?></h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-primary-500"><?php echo e(__("messages.footer.track_order")); ?></a></li>
                        <li><a href="#" class="hover:text-primary-500"><?php echo e(__("messages.footer.payment_methods")); ?></a></li>
                        <li><a href="#" class="hover:text-primary-500"><?php echo e(__("messages.footer.shipping_info")); ?></a></li>
                        <li><a href="<?php echo e(route('page.show', 'terms-and-conditions')); ?>" class="hover:text-primary-500"><?php echo e(__("messages.footer.terms")); ?></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="font-bold mb-4"><?php echo e(__("messages.footer.contact_us")); ?></h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-phone text-primary-500"></i>
                            <span>01234567890</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-envelope text-primary-500"></i>
                            <span>info@stylemasr.com</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-primary-500"></i>
                            <span><?php echo e(__("messages.footer.address")); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                <p>&copy; <?php echo e(date('Y')); ?> Style Masr. <?php echo e(__("messages.footer.copyright")); ?><br><?php echo e(__("messages.footer.made_by")); ?></p>
            </div>
        </div>
    </footer>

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
            navigator.serviceWorker.addEventListener('controllerchange', function() {
                if (!window.__swNavigating) location.reload();
            });
        });
    }
    </script>

    
    <script>
    // Page transitions are handled purely by the CSS `main { animation: appFadeIn }`
    // entrance animation on full page loads. Re-triggering it on every link click
    // caused a visible flicker (blink) before navigation, so it was removed.
    </script>

    
    <script>
    (function() {
        if (window.innerWidth >= 768) return;

        var startY = 0;
        var pulling = false;
        var threshold = 70;
        var pullDistance = 0;
        var indicator = document.createElement('div');
        indicator.className = 'ptr-indicator';
        indicator.innerHTML = '<span class="spinner"></span> جاري التحديث...';
        document.body.appendChild(indicator);

        document.addEventListener('touchstart', function(e) {
            if (window.scrollY > 5) return;
            startY = e.touches[0].clientY;
            pulling = true;
            pullDistance = 0;
        }, { passive: true });

        document.addEventListener('touchmove', function(e) {
            if (!pulling) return;
            var currentY = e.touches[0].clientY;
            pullDistance = Math.max(0, currentY - startY);
            if (pullDistance > 20) {
                var progress = Math.min(100, Math.round((pullDistance / threshold) * 100));
                indicator.innerHTML = pullDistance > threshold
                    ? '<svg class="w-4 h-4 ml-1.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg> أفلت للتحديث'
                    : '<svg class="w-4 h-4 ml-1.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg> اسحب للتحديث';
                indicator.classList.add('visible');
            }
        }, { passive: true });

        document.addEventListener('touchend', function() {
            if (!pulling) return;
            if (pullDistance > threshold) {
                indicator.innerHTML = '<span class="spinner"></span> جاري التحديث...';
                setTimeout(function() {
                    window.location.reload();
                }, 400);
            } else {
                indicator.classList.remove('visible');
            }
            pulling = false;
            pullDistance = 0;
        }, { passive: true });
    })();
    </script>

    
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
                installBar.style.cssText = 'position:fixed;bottom:80px;left:50%;transform:translateX(-50%);z-index:9999;background:#d4af37;color:#fff;padding:12px 24px;border-radius:14px;font-weight:700;font-size:14px;cursor:pointer;box-shadow:0 4px 20px rgba(212,175,55,0.4);display:flex;align-items:center;gap:10px;max-width:90%;white-space:nowrap;direction:rtl;font-family:Cairo,sans-serif;';
                installBar.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/></svg> تثبيت التطبيق';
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

    <?php echo $__env->yieldPushContent('scripts'); ?>

<script>
function refreshCounts() {
    fetch('/api/counts').then(function(r){return r.json()}).then(function(d){
        var wb=document.getElementById('wishlist-badge-desktop');
        if(wb){wb.textContent=d.wishlist_count||0;wb.style.display=d.wishlist_count>0?'flex':'none';}
        var wbm=document.getElementById('wishlist-badge-mobile');
        if(wbm){wbm.textContent=d.wishlist_count||0;wbm.style.display=d.wishlist_count>0?'flex':'none';}
        var cb=document.getElementById('cart-badge-desktop');
        if(cb){cb.textContent=d.cart_count||0;cb.style.display=d.cart_count>0?'flex':'none';}
        var cm=document.getElementById('cart-badge-mobile');
        if(cm){cm.textContent=d.cart_count||0;cm.style.display=d.cart_count>0?'flex':'none';}
    });
}
document.addEventListener('wishlist-updated',refreshCounts);
document.addEventListener('cart-updated',refreshCounts);
document.addEventListener('DOMContentLoaded', refreshCounts);

// Shared AJAX add-to-cart (used by product cards / related products)
function addToCartAjax(productId, btn) {
    if (btn) btn.disabled = true;
    const form = document.createElement('form');
    form.action = '<?php echo e(route("cart.add")); ?>';
    form.method = 'POST';
    form.innerHTML = '<?php echo csrf_field(); ?><input type="hidden" name="product_id" value="' + productId + '"><input type="hidden" name="quantity" value="1">';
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
        if (window.showToast) window.showToast('حدث خطأ، حاولي مرة أخرى');
    }).finally(function(){
        if (btn) btn.disabled = false;
    });
}

// Shared AJAX wishlist toggle (used by product cards, home, related products)
function toggleWishlistAjax(productId, btn) {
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
            }
            document.dispatchEvent(new CustomEvent('wishlist-updated'));
        }).catch(function(){});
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
        }
    }).catch(function(){}).finally(function(){
        form.dataset.ajaxBound = '0';
    });
}, true);
</script>

</body>
</html>
<?php /**PATH /var/www/style-masr/resources/views/layouts/frontend.blade.php ENDPATH**/ ?>