<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق الثنائي - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .code-input {
            letter-spacing: 0.5em;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-[#1a1a2e] to-[#16213e] p-8 text-center">
                <div class="w-20 h-20 bg-[#C9A84C]/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-[#C9A84C] text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-white">التحقق الثنائي</h1>
                <p class="text-gray-400 text-sm mt-2">أدخل الرمز من تطبيق المصادقة</p>
            </div>

            {{-- Form --}}
            <div class="p-8">
                @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <p class="text-sm text-red-700">{{ $errors->first() }}</p>
                </div>
                @endif

                <form method="POST" action="{{ route('control-style.2fa.verify.post') }}">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-3 text-center">
                            رمز التحقق (6 أرقام)
                        </label>
                        <input type="text"
                               name="code"
                               id="code"
                               required
                               maxlength="6"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               autofocus
                               placeholder="000000"
                               class="code-input w-full border-2 border-gray-300 rounded-xl px-4 py-4 focus:border-[#C9A84C] focus:outline-none transition-colors">
                        <p class="text-xs text-gray-400 text-center mt-2">
                            <i class="fas fa-mobile-alt ml-1"></i>
                            افتح تطبيق Google Authenticator أو Authy واحصل على الرمز
                        </p>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-[#C9A84C] to-[#8B7355] text-white font-bold py-4 rounded-xl hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        تأكيد الدخول
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('control-style.login') }}" class="text-sm text-gray-500 hover:text-[#C9A84C] transition-colors">
                        <i class="fas fa-arrow-right ml-1"></i>
                        العودة لتسجيل الدخول
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus and auto-submit when 6 digits entered
        document.getElementById('code').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length === 6) {
                this.closest('form').submit();
            }
        });
    </script>
</body>
</html>
