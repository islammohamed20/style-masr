<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'لوحة التحكم'); ?> - Style Masr</title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">

    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>

    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * { font-family: 'Tajawal', sans-serif; }

        :root {
            --sidebar-w: 280px;
            --sidebar-w-collapsed: 0px;
            --brand: #d4af37;
            --brand-soft: #f6e8c7;
            --ink: #1f2937;
            --ink-soft: #6b7280;
            --line: #e5e7eb;
            --bg: #f3f4f6;
        }

        .admin-body {
            background: var(--bg);
            min-height: 100vh;
        }

        
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: linear-gradient(180deg, #111827 0%, #0f172a 100%);
            z-index: 50;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            flex-shrink: 0;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0;
        }

        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 2px; }

        .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .7rem 1.5rem;
            color: #94a3b8;
            font-weight: 500;
            font-size: .9rem;
            border-right: 3px solid transparent;
            transition: all .2s;
            text-decoration: none;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,.06);
            border-right-color: rgba(212,175,55,.5);
        }

        .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(212,175,55,.2), transparent);
            border-right-color: var(--brand);
        }

        .nav-link i { width: 20px; text-align: center; font-size: 1rem; }

        
        .main-area {
            margin-right: var(--sidebar-w);
            transition: margin .3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        
        .topbar {
            background: rgba(255,255,255,.9);
            border-bottom: 1px solid var(--line);
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: .5rem;
            flex-shrink: 0;
        }

        .topbar-btn {
            width: 36px;
            height: 36px;
            border-radius: .5rem;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            cursor: pointer;
        }

        .topbar-btn:hover {
            background: #f9fafb;
            color: var(--ink);
        }

        
        .content-area {
            flex: 1;
            padding: 1.5rem;
        }

        
        .admin-card {
            background: #fff;
            border-radius: 1rem;
            border: 1px solid var(--line);
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
        }

        .admin-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            flex-wrap: wrap;
        }

        .admin-card-body {
            padding: 1.25rem;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: .875rem;
        }

        .admin-table thead {
            background: #f9fafb;
        }

        .admin-table th {
            padding: .75rem 1rem;
            text-align: right;
            font-weight: 600;
            color: var(--ink-soft);
            font-size: .8rem;
            white-space: nowrap;
        }

        .admin-table td {
            padding: .75rem 1rem;
            border-top: 1px solid var(--line);
            color: var(--ink);
        }

        .admin-table tbody tr:hover {
            background: #fafaf7;
        }

        
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .2rem .65rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-status i { font-size: .5rem; opacity: .7; }

        
        .action-group {
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        .action-btn {
            padding: .35rem .65rem;
            border-radius: .5rem;
            font-size: .75rem;
            font-weight: 700;
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink-soft);
            transition: all .15s;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            text-decoration: none;
        }

        .action-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        .action-btn-show { color: #2563eb; border-color: #bfdbfe; background: #eff6ff; }
        .action-btn-show:hover { background: #dbeafe; }
        .action-btn-edit { color: #b45309; border-color: #fde68a; background: #fffbeb; }
        .action-btn-edit:hover { background: #fef3c7; }
        .action-btn-delete { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
        .action-btn-delete:hover { background: #fee2e2; }

        
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .5rem;
        }

        .filter-bar input,
        .filter-bar select {
            border: 1px solid #d1d5db;
            border-radius: .5rem;
            padding: .45rem .75rem;
            font-size: .875rem;
            background: #fff;
            color: var(--ink);
            min-width: 140px;
        }

        .filter-bar input:focus,
        .filter-bar select:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(212,175,55,.15);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1.25rem;
            border-radius: .5rem;
            font-weight: 700;
            font-size: .875rem;
            transition: all .2s;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }

        .btn-primary-solid {
            background: var(--ink);
            color: #fff;
        }
        .btn-primary-solid:hover { background: #374151; }

        .btn-primary-gold {
            background: linear-gradient(135deg, #d4af37, #b8941f);
            color: #fff;
            box-shadow: 0 4px 12px rgba(212,175,55,.3);
        }
        .btn-primary-gold:hover { box-shadow: 0 6px 20px rgba(212,175,55,.4); }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .5rem 1.25rem;
            border-radius: .5rem;
            font-weight: 600;
            font-size: .875rem;
            border: 1px solid #d1d5db;
            background: #fff;
            color: var(--ink-soft);
            transition: all .2s;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-outline:hover { background: #f9fafb; border-color: #9ca3af; }

        
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1rem 0;
        }

        
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }

        .modal-box {
            background: #fff;
            border-radius: 1rem;
            padding: 1.5rem;
            max-width: 420px;
            width: 90%;
            box-shadow: 0 25px 50px rgba(0,0,0,.25);
        }

        
        .flash-wrap {
            position: fixed;
            top: 1rem;
            left: 50%;
            transform: translateX(50%);
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: .5rem;
            pointer-events: none;
        }

        .flash-toast {
            pointer-events: auto;
            padding: .75rem 1.25rem;
            border-radius: .75rem;
            font-weight: 600;
            font-size: .875rem;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
            display: flex;
            align-items: center;
            gap: .6rem;
            min-width: 280px;
            max-width: 480px;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .flash-success { background: #059669; color: #fff; }
        .flash-warning { background: #d97706; color: #fff; }
        .flash-error { background: #dc2626; color: #fff; }

        
        .mobile-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 45;
            display: none;
        }

        
        @media (max-width: 1023px) {
            .sidebar {
                transform: translateX(100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .mobile-overlay.open {
                display: block;
            }
            .main-area {
                margin-right: 0;
            }
            .content-area {
                padding: 1rem;
            }
        }

        @media (min-width: 1024px) {
            .mobile-overlay { display: none !important; }
            .sidebar-toggle-mobile { display: none !important; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin-body" x-data="adminApp()">
    
    <div class="flash-wrap">
        <template x-for="(toast, idx) in toasts" :key="idx">
            <div class="flash-toast" :class="'flash-' + toast.type"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0 translate-y-[-12px]"
                 @click="removeToast(idx)">
                <i class="fas" :class="toast.type === 'success' ? 'fa-check-circle' : toast.type === 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle'"></i>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    
    <div class="mobile-overlay" :class="{ 'open': sidebarOpen }" @click="sidebarOpen = false"></div>

    
    <aside class="sidebar" :class="{ 'open': sidebarOpen }">
        <div class="sidebar-header">
            <p class="text-[.6rem] tracking-[.2em] text-amber-300/70 mb-1">STYLE MASR</p>
            <h1 class="text-xl font-black text-white leading-tight">لوحة التحكم</h1>
            <p class="text-[.7rem] text-slate-400 mt-1">إدارة المتجر بالكامل</p>
        </div>

        <nav class="sidebar-nav">
            <a href="<?php echo e(route('control-style.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="fas fa-chart-pie"></i> الرئيسية
            </a>
            <a href="<?php echo e(route('control-style.products.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
                <i class="fas fa-box"></i> المنتجات
            </a>
            <a href="<?php echo e(route('control-style.categories.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                <i class="fas fa-folder"></i> التصنيفات
            </a>
            <a href="<?php echo e(route('control-style.shein.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.shein.*') ? 'active' : ''); ?>">
                <i class="fas fa-sync-alt"></i> Syncing Shein
            </a>
            <a href="<?php echo e(route('control-style.brands.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.brands.*') ? 'active' : ''); ?>">
                <i class="fas fa-tag"></i> الماركات
            </a>
            <a href="<?php echo e(route('control-style.orders.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">
                <i class="fas fa-shopping-bag"></i> الطلبات
            </a>
            <a href="<?php echo e(route('control-style.customers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.customers.*') ? 'active' : ''); ?>">
                <i class="fas fa-users"></i> العملاء
            </a>
            <a href="<?php echo e(route('control-style.coupons.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.coupons.*') ? 'active' : ''); ?>">
                <i class="fas fa-ticket-alt"></i> الكوبونات
            </a>
                        <a href="<?php echo e(route('control-style.attributes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.attributes.*') ? 'active' : ''); ?>">
                <i class="fas fa-list"></i> الخصائص
            </a>
            <a href="<?php echo e(route('control-style.payments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.payments.*') ? 'active' : ''); ?>">
                <i class="fas fa-credit-card"></i> المدفوعات
            </a>
            <a href="<?php echo e(route('control-style.banners.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.banners.*') ? 'active' : ''); ?>">
                <i class="fas fa-image"></i> البنرات
            </a>
            <a href="<?php echo e(route('control-style.flash_sales.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.flash_sales.*') ? 'active' : ''); ?>">
                <i class="fas fa-bolt"></i> عروض فلاش
            </a>
            <a href="<?php echo e(route('control-style.shipping.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.shipping.*') ? 'active' : ''); ?>">
                <i class="fas fa-truck"></i> طرق الشحن
            </a>

                        <a href="<?php echo e(route('control-style.users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <i class="fas fa-user-shield"></i> المستخدمين
            </a>
            <a href="<?php echo e(route('control-style.email-templates.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.email-templates.*') ? 'active' : ''); ?>">
                <i class="fas fa-envelope-open-text"></i> قوالب البريد
            </a>
            <a href="<?php echo e(route('control-style.emails.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.emails.*') ? 'active' : ''); ?>">
                <i class="fas fa-paper-plane"></i> البريد الإلكتروني
            </a>
            <a href="<?php echo e(route('control-style.whatsapp.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.whatsapp.index') ? 'active' : ''); ?>">
                <i class="fab fa-whatsapp"></i> مراقبة الواتساب
            </a>
            <a href="<?php echo e(route('control-style.whatsapp.templates.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.whatsapp.templates.*') ? 'active' : ''); ?>">
                <i class="fas fa-file-alt"></i> قوالب الواتساب
            </a>
            <a href="<?php echo e(route('control-style.notifications.index')); ?>" class="nav-link <?php echo e(request()->routeIs('control-style.notifications.*') ? 'active' : ''); ?>">
                <i class="fas fa-bell"></i> الإشعارات
            </a>
            <a href="<?php echo e(route('control-style.2fa.index')); ?>" class="nav-link <?php echo e(request()->routeIs('control-style.2fa.*') ? 'active' : ''); ?>">
                <i class="fas fa-shield-alt"></i> التحقق الثنائي (2FA)
            </a>
<div class="px-6 my-2">
                <hr class="border-white/10">
            </div>

            <a href="<?php echo e(route('control-style.maintenance.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.maintenance.*') ? 'active' : ''); ?>">
                <i class="fas fa-tools"></i> أدوات الصيانة
            </a>
            <a href="<?php echo e(route('control-style.settings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
                <i class="fas fa-cog"></i> الإعدادات
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 flex-shrink-0">
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="flex items-center gap-2 text-slate-400 hover:text-white text-sm transition">
                <i class="fas fa-external-link-alt text-xs"></i>
                <span>عرض المتجر</span>
            </a>
        </div>
    </aside>

    
    <div class="main-area">
        
        <header class="topbar">
            <div class="flex items-center gap-3 min-w-0">
                <button class="topbar-btn sidebar-toggle-mobile lg:hidden" @click="sidebarOpen = !sidebarOpen">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="topbar-title"><?php echo $__env->yieldContent('title', 'لوحة التحكم'); ?></h2>
            </div>
            <div class="topbar-actions flex items-center gap-2" id="admin-header-actions">
                <form method="POST" action="<?php echo e(route('control-style.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="topbar-btn" title="تسجيل الخروج">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        
        <main class="content-area">
            <?php if($errors->any()): ?>
            <div class="mb-4 p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm">
                <ul class="list-disc pr-5 space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function adminApp() {
        return {
            sidebarOpen: false,
            toasts: [],
            init() {
                <?php if(session('success')): ?>
                this.addToast('success', '<?php echo e(session('success')); ?>');
                <?php endif; ?>
                <?php if(session('warning')): ?>
                this.addToast('warning', '<?php echo e(session('warning')); ?>');
                <?php endif; ?>
                <?php if(session('error')): ?>
                this.addToast('error', '<?php echo e(session('error')); ?>');
                <?php endif; ?>
            },
            addToast(type, message) {
                this.toasts.push({ type, message });
                setTimeout(() => {
                    this.removeToast(0);
                }, 4000);
            },
            removeToast(idx) {
                if (this.toasts[idx]) {
                    this.toasts.splice(idx, 1);
                }
            }
        }
    }
    </script>
    <script>
(function() {
    function flashHint(msg) {
        var el = document.createElement('div');
        el.textContent = msg;
        el.style.cssText = 'position:fixed;bottom:1rem;left:50%;transform:translateX(-50%);background:#1f2937;color:#fff;padding:.5rem 1.25rem;border-radius:.75rem;font-size:.8rem;font-weight:600;z-index:300;opacity:0;transition:opacity .3s;pointer-events:none;';
        document.body.appendChild(el);
        requestAnimationFrame(function() { el.style.opacity = '1'; });
        setTimeout(function() { el.style.opacity = '0'; setTimeout(function() { el.remove(); }, 300); }, 1500);
    }

    function findForm() {
        var forms = Array.from(document.querySelectorAll('main form, .admin-card form, form'));

        function isValidSaveForm(form) {
            if (!form || form.hasAttribute('data-skip-save')) return false;
            var action = (form.getAttribute('action') || '').toLowerCase();
            if (!action || action.indexOf('logout') !== -1) return false;

            var methodInput = form.querySelector('input[name="_method"]');
            if (methodInput) {
                var spoofed = (methodInput.value || '').toUpperCase();
                // Exclude DELETE forms (delete/destroy)
                if (spoofed === 'DELETE') return false;
                // Accept PUT / PATCH (update forms)
                return spoofed === 'PUT' || spoofed === 'PATCH';
            }

            // Accept POST forms that have a submit button (create/store forms)
            // Laravel resource routes use POST to the resource URL (e.g., /control-style/products)
            var m = (form.getAttribute('method') || '').toUpperCase();
            if (m !== 'POST') return false;
            var hasSubmit = form.querySelector('button[type="submit"], input[type="submit"]');
            return !!hasSubmit;
        }

        // Prefer update forms (PUT/PATCH) over create forms
        var preferred = forms.find(function(form) {
            if (!isValidSaveForm(form)) return false;
            var methodInput = form.querySelector('input[name="_method"]');
            return methodInput && ['PUT', 'PATCH'].indexOf((methodInput.value || '').toUpperCase()) !== -1;
        });

        if (preferred) return preferred;

        return forms.find(isValidSaveForm) || null;
    }

    function findCreateLink() {
        // Find link with /create in href (standard Laravel resource route pattern)
        var links = document.querySelectorAll('a[href*="/create"]');
        if (links.length) return links[0];
        // Fallback: find button/link that contains إضافة or إنشاء text
        var btns = document.querySelectorAll('a, button');
        for (var i = 0; i < btns.length; i++) {
            var t = (btns[i].textContent || '').trim();
            if (t.indexOf('إضافة') !== -1 || t.indexOf('إنشاء') !== -1) return btns[i];
        }
        return null;
    }

    function findDeleteBtn() {
        // Look for dedicated delete buttons or links
        var explicit = document.querySelector(
            '.action-btn-delete, .btn-danger[href*="destroy"], .btn-danger[data-delete],' +
            'button[data-delete], a[data-delete]'
        );
        if (explicit) return explicit;

        // Look for a submit button inside a DELETE-spoofed form
        var forms = document.querySelectorAll('form');
        for (var i = 0; i < forms.length; i++) {
            var mi = forms[i].querySelector('input[name="_method"]');
            if (mi && (mi.value || '').toUpperCase() === 'DELETE') {
                var btn = forms[i].querySelector('button[type="submit"], input[type="submit"]');
                if (btn) return btn;
            }
        }
        return null;
    }

    function findSearchInput() {
        return document.querySelector('input[type="search"], input[name="search"], input[name="q"], input[placeholder*="بحث"], input[data-search]');
    }

document.addEventListener('keydown', function(e) {
        var isCtrl = e.ctrlKey || e.metaKey;
        var tag = (e.target.tagName || '').toUpperCase();

        // Ignore when typing in inputs (except for Ctrl+S and Ctrl+Shift+D)
        var inInput = (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT');

        // ─── Ctrl+S → Save / Submit form ───
        if (isCtrl && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 's') {
            e.preventDefault();
            var form = findForm();
            if (form) {
                var btn = form.querySelector('button[type="submit"]');
                if (btn) btn.click(); else form.submit();
                flashHint('⌘S → حفظ');
            } else {
                flashHint('لا يوجد نموذج للحفظ');
            }
            return;
        }

        // ─── Ctrl+Shift+N → Create new (changed from Ctrl+N — browser reserved) ───
        if (isCtrl && e.shiftKey && !e.altKey && e.key.toLowerCase() === 'n') {
            e.preventDefault();
            var link = findCreateLink();
            if (link) {
                link.click();
                flashHint('⌘⇧N → إضافة جديد');
            } else {
                flashHint('لا يوجد زر إضافة');
            }
            return;
        }

        // ─── Ctrl+Shift+D → Delete with confirm ───
        if (isCtrl && e.shiftKey && !e.altKey && e.key.toLowerCase() === 'd') {
            e.preventDefault();
            var delBtn = findDeleteBtn();
            if (delBtn) {
                if (confirm('تأكيد الحذف؟')) {
                    delBtn.click();
                    flashHint('⌘⇧D → حذف');
                }
            } else {
                flashHint('لا يوجد زر حذف');
            }
            return;
        }

        // ─── Ctrl+/ → Focus search (changed from Ctrl+F — browser reserved) ───
        if (isCtrl && !e.shiftKey && !e.altKey && e.key === '/') {
            e.preventDefault();
            var inp = findSearchInput();
            if (inp) {
                inp.focus();
                inp.select();
                flashHint('⌘/ → بحث');
            } else {
                flashHint('لا يوجد حقل بحث');
            }
            return;
        }

        // ─── Escape → Close modals / blur inputs ───
        if (e.key === 'Escape') {
            // Close any open modal
            var modal = document.querySelector('.modal-overlay');
            if (modal) {
                var closeBtn = modal.querySelector('button[data-close], [data-dismiss]');
                if (closeBtn) closeBtn.click(); else modal.remove();
                return;
            }
            // Blur current input
            if (inInput) {
                e.target.blur();
            }
            return;
        }
    });
})();
</script>
<script src="/js/control-style-notifications.js"></script>
</body>
</html>

<?php /**PATH /var/www/style-masr/resources/views/layouts/admin.blade.php ENDPATH**/ ?>