{{-- Store-styled "page not found". Stand-alone on purpose: unmatched URLs reach it without the web middleware (no session, no shared layout data). --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#FFFFFF">
    <title>الصفحة غير موجودة — Style Masr</title>
    <script>
    (function () {
        var saved = null; try { saved = localStorage.getItem('sm_mode'); } catch (e) {}
        var dark = saved === 'dark';
        document.documentElement.classList.toggle('dark', dark);
        document.querySelector('meta[name="theme-color"]').content = dark ? '#0A0A0A' : '#FFFFFF';
    })();
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192x192.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-ivory text-ink min-h-screen flex flex-col">
    <header class="bg-bar border-b border-line">
        <div class="container-lux h-16 flex items-center justify-center">
            <a href="{{ url('/') }}" aria-label="Style Masr">
                <img src="{{ asset('images/logo-word.webp') }}" alt="Style Masr" class="h-7 w-auto brightness-0 dark:invert">
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-16">
        <div class="panel max-w-md w-full text-center px-6 py-10">
            <p class="text-[64px] leading-none font-extrabold tabular-nums text-ink" dir="ltr">404</p>
            <h1 class="mt-4 text-xl font-extrabold">الصفحة دي مش موجودة</h1>
            <p class="mt-2 text-sm text-muted">ممكن يكون الرابط اتغيّر أو المنتج اتشال. جرّبي تدوّري عليه من المتجر.</p>
            <p class="mt-4 text-xs text-muted" dir="ltr" lang="en">This page doesn't exist. It may have moved or been removed.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-2.5 justify-center">
                <a href="{{ url('/products') }}" class="btn-primary">تسوّقي الكل <span class="sr-only" lang="en">Shop all</span></a>
                <a href="{{ url('/') }}" class="btn-outline">الصفحة الرئيسية <span class="sr-only" lang="en">Home</span></a>
            </div>
        </div>
    </main>
</body>
</html>
