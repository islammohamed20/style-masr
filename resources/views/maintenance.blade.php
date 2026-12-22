{{--
    Shown to customers while maintenance mode is on (CheckMaintenance).
    Both languages on one page: Arabic first and larger, English under it,
    because the language switch itself is blocked while the site is closed.
--}}
@php
    $whatsapp = \App\Models\Setting::get('whatsapp_number');
    $facebook = \App\Models\Setting::get('facebook_url');
    $email = \App\Models\Setting::get('email');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>الموقع في وضع الصيانة | Under maintenance - Style Masr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: Almarai, Figtree, sans-serif; }
        [lang="en"] { font-family: Figtree, sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .icon-bg { background: linear-gradient(135deg, #2B2B2B 0%, #111111 100%); }
        .pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <main class="max-w-2xl w-full text-center py-10">
        <div class="w-28 h-28 mx-auto mb-8 rounded-full icon-bg flex items-center justify-center pulse">
            <i class="fas fa-tools text-white text-4xl" aria-hidden="true"></i>
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">الموقع في وضع الصيانة</h1>
        <p class="mt-3 text-gray-300 text-lg">بنحسّن الموقع عشان نقدّم لك تجربة أفضل، وراجعين قريب.</p>

        <div class="mt-8" lang="en" dir="ltr">
            <h2 class="text-2xl md:text-3xl font-bold text-white/90">We're under maintenance</h2>
            <p class="mt-2 text-gray-400">We're improving the site to give you a better experience. We'll be back soon.</p>
        </div>

        @if($maintenanceUntil)
        <div class="mt-10 bg-white/10 backdrop-blur-sm rounded-2xl p-6 md:p-8 border border-white/20">
            <h3 class="text-xl font-bold text-white mb-1"><i class="fas fa-clock me-2" aria-hidden="true"></i>الوقت المتبقي</h3>
            <p class="text-sm text-gray-400 mb-5" lang="en" dir="ltr">Time remaining</p>
            <div id="countdown" class="grid grid-cols-4 gap-3 md:gap-4">
                @foreach(['days' => ['يوم', 'Days'], 'hours' => ['ساعة', 'Hours'], 'minutes' => ['دقيقة', 'Minutes'], 'seconds' => ['ثانية', 'Seconds']] as $id => [$ar, $en])
                <div class="bg-white/10 rounded-xl p-3 md:p-4">
                    <div id="{{ $id }}" class="text-3xl font-bold text-white tabular-nums">00</div>
                    <div class="text-gray-200 text-sm">{{ $ar }}</div>
                    <div class="text-gray-400 text-xs" lang="en">{{ $en }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-10 grid sm:grid-cols-2 gap-4">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-start">
                <h3 class="text-lg font-bold text-white mb-3">بنشتغل على:</h3>
                <ul class="text-gray-300 space-y-2">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white" aria-hidden="true"></i>سرعة أكبر للموقع</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white" aria-hidden="true"></i>مزايا جديدة</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white" aria-hidden="true"></i>تجربة تسوّق أسهل</li>
                </ul>
            </div>
            <div class="bg-white/5 rounded-2xl p-6 border border-white/10 text-start" lang="en" dir="ltr">
                <h3 class="text-lg font-bold text-white/90 mb-3">What we're working on:</h3>
                <ul class="text-gray-400 space-y-2">
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white/80" aria-hidden="true"></i>A faster site</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white/80" aria-hidden="true"></i>New features</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check-circle text-white/80" aria-hidden="true"></i>Easier shopping</li>
                </ul>
            </div>
        </div>

        @if($whatsapp || $facebook || $email)
        <div class="mt-10 text-sm">
            <p class="text-gray-300">محتاجة مساعدة؟ تواصلي معانا</p>
            <p class="text-gray-400" lang="en" dir="ltr">Need help? Contact us</p>
            <div class="flex justify-center gap-5 mt-4">
                @if($whatsapp)
                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" target="_blank" rel="noopener" class="text-white/80 hover:text-white transition-colors" aria-label="WhatsApp"><i class="fab fa-whatsapp text-2xl"></i></a>
                @endif
                @if($facebook)
                <a href="{{ $facebook }}" target="_blank" rel="noopener" class="text-white/80 hover:text-white transition-colors" aria-label="Facebook"><i class="fab fa-facebook text-2xl"></i></a>
                @endif
                @if($email)
                <a href="mailto:{{ $email }}" class="text-white/80 hover:text-white transition-colors" aria-label="Email"><i class="fas fa-envelope text-2xl"></i></a>
                @endif
            </div>
        </div>
        @endif

        <p class="mt-12 text-xs text-gray-500" lang="en" dir="ltr">&copy; {{ date('Y') }} Style Masr</p>
    </main>

    @if($maintenanceUntil)
    <script>
        const targetDate = new Date(@js($maintenanceUntil)).getTime();

        function updateCountdown() {
            const distance = targetDate - Date.now();

            if (distance < 0) {
                document.getElementById('countdown').innerHTML = '<div class="col-span-4 text-white text-2xl font-bold">الموقع رجع يشتغل! <span lang="en" class="block text-lg text-gray-300 mt-1">We\'re back!</span></div>';
                setTimeout(() => location.reload(), 3000);
                return;
            }

            const parts = {
                days: Math.floor(distance / 86400000),
                hours: Math.floor((distance % 86400000) / 3600000),
                minutes: Math.floor((distance % 3600000) / 60000),
                seconds: Math.floor((distance % 60000) / 1000),
            };
            for (const [id, value] of Object.entries(parts)) {
                document.getElementById(id).textContent = String(value).padStart(2, '0');
            }
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>
    @endif
</body>
</html>
