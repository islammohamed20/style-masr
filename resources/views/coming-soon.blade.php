<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قريباً - Style Masr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        }
        .gold-gradient {
            background: linear-gradient(135deg, #C9A84C 0%, #8B7355 100%);
        }
        .float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full text-center">
        <div class="mb-8">
            <div class="w-32 h-32 mx-auto mb-6 rounded-full gold-gradient flex items-center justify-center float">
                <i class="fas fa-rocket text-white text-5xl"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">قريباً</h1>
            <p class="text-gray-300 text-lg mb-8">نحن نعمل على شيء رائع لكم</p>
        </div>

        @if($maintenanceUntil)
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 mb-8 border border-white/20">
            <h2 class="text-xl font-bold text-white mb-4">
                <i class="fas fa-hourglass-half ml-2 text-[#C9A84C]"></i>
                يبدأ العمل في
            </h2>
            <div id="countdown" class="grid grid-cols-4 gap-4">
                <div class="bg-white/10 rounded-xl p-4">
                    <div id="days" class="text-3xl font-bold text-[#C9A84C]">00</div>
                    <div class="text-gray-300 text-sm">يوم</div>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div id="hours" class="text-3xl font-bold text-[#C9A84C]">00</div>
                    <div class="text-gray-300 text-sm">ساعة</div>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div id="minutes" class="text-3xl font-bold text-[#C9A84C]">00</div>
                    <div class="text-gray-300 text-sm">دقيقة</div>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                    <div id="seconds" class="text-3xl font-bold text-[#C9A84C]">00</div>
                    <div class="text-gray-300 text-sm">ثانية</div>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 mb-8">
            <h3 class="text-lg font-bold text-white mb-3">اشترك ليصلك الإشعار عند الإطلاق</h3>
            <form class="flex gap-2">
                <input type="email" placeholder="بريدك الإلكتروني" 
                       class="flex-1 bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#C9A84C]">
                <button type="submit" class="gold-gradient text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition-opacity">
                    اشترك
                </button>
            </form>
        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
            <h3 class="text-lg font-bold text-white mb-3">ما الذي نعمل عليه؟</h3>
            <ul class="text-gray-300 space-y-2 text-right">
                <li class="flex items-center gap-2">
                    <i class="fas fa-star text-[#C9A84C]"></i>
                    منتجات جديدة ومميزة
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-star text-[#C9A84C]"></i>
                    تجربة تسوق أفضل
                </li>
                <li class="flex items-center gap-2">
                    <i class="fas fa-star text-[#C9A84C]"></i>
                    عروض حصرية
                </li>
            </ul>
        </div>

        <div class="mt-8 text-gray-400 text-sm">
            <p>تابعنا على:</p>
            <div class="flex justify-center gap-4 mt-3">
                @if($whatsapp = \App\Models\Setting::get('whatsapp_number'))
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="text-[#C9A84C] hover:text-white transition-colors">
                    <i class="fab fa-whatsapp text-2xl"></i>
                </a>
                @endif
                @if($facebook = \App\Models\Setting::get('facebook_url'))
                <a href="{{ $facebook }}" target="_blank" class="text-[#C9A84C] hover:text-white transition-colors">
                    <i class="fab fa-facebook text-2xl"></i>
                </a>
                @endif
                @if($instagram = \App\Models\Setting::get('instagram_url'))
                <a href="{{ $instagram }}" target="_blank" class="text-[#C9A84C] hover:text-white transition-colors">
                    <i class="fab fa-instagram text-2xl"></i>
                </a>
                @endif
                @if($tiktok = \App\Models\Setting::get('tiktok_url'))
                <a href="{{ $tiktok }}" target="_blank" class="text-[#C9A84C] hover:text-white transition-colors">
                    <i class="fab fa-tiktok text-2xl"></i>
                </a>
                @endif
            </div>
        </div>
    </div>

    @if($maintenanceUntil)
    <script>
        const targetDate = new Date('{{ $maintenanceUntil }}').getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance < 0) {
                document.getElementById('countdown').innerHTML = '<div class="col-span-4 text-[#C9A84C] text-2xl font-bold">تم الإطلاق!</div>';
                setTimeout(() => location.reload(), 3000);
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    </script>
    @endif
</body>
</html>
