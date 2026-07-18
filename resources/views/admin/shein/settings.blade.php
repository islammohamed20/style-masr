@extends('layouts.admin')

@section('title', 'SHEIN Sync Settings')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">SHEIN Sync Settings</h1>
        <p class="text-gray-600 mt-2">إعدادات تحويل العملة والنسبة المئوية للمنتجات المجلوبة من SHEIN</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form method="POST" action="{{ route('control-style.shein.settings.update') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- SAR to EGP Rate -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        سعر SAR إلى EGP
                    </label>
                    <div class="flex gap-2">
                        <input type="number" step="0.0001" name="sar_to_egp_rate" value="{{ $settings->sar_to_egp_rate ?? 13.0 }}" 
                               class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                        <button type="button" onclick="updateExchangeRate()" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-sync-alt"></i> تحديث تلقائي
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">سعر الريال السعودي مقابل الجنيه المصري</p>
                </div>

                <!-- Markup Percentage -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        النسبة المئوية المضافة (%)
                    </label>
                    <input type="number" step="0.01" min="0" max="100" name="markup_percentage" value="{{ $settings->markup_percentage }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                    <p class="text-xs text-gray-500 mt-1">سيتم إضافة هذه النسبة على السعر المحول</p>
                </div>

                <!-- Auto Sync -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        المزامنة التلقائية
                    </label>
                    <div class="flex items-center">
                        <input type="checkbox" name="auto_sync" value="1" {{ $settings->auto_sync ? 'checked' : '' }} 
                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="mr-2 text-sm text-gray-600">تفعيل المزامنة التلقائية</span>
                    </div>
                </div>

                <!-- Sync Interval -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        فترة المزامنة (ساعات)
                    </label>
                    <input type="number" min="1" max="720" name="sync_interval_hours" value="{{ $settings->sync_interval_hours }}" 
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                    <p class="text-xs text-gray-500 mt-1">الفترة الزمنية بين كل مزامنة وأخرى</p>
                </div>
            </div>

            <!-- Example Calculation -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-2">مثال حسابي:</h3>
                <div class="text-sm text-gray-600">
                    @php
                        $exampleRate = $settings->sar_to_egp_rate ?? 13.0;
                        $examplePrice = 10.00;
                    @endphp
                    <p>السعر الأصلي: {{ $examplePrice }} SAR</p>
                    <p>سعر الصرف: {{ number_format($exampleRate, 4) }} EGP</p>
                    <p>السعر المحول: {{ number_format($examplePrice * $exampleRate, 2) }} EGP</p>
                    <p>النسبة المضافة ({{ $settings->markup_percentage }}%): {{ number_format(($examplePrice * $exampleRate) * ($settings->markup_percentage / 100), 2) }} EGP</p>
                    <p class="font-bold text-lg mt-2">السعر النهائي: {{ number_format(($examplePrice * $exampleRate) * (1 + $settings->markup_percentage / 100), 2) }} EGP</p>
                </div>
            </div>

            <!-- Last Sync Info -->
            @if($settings->last_sync_at)
            <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>آخر مزامنة:</strong> {{ $settings->last_sync_at->format('Y-m-d H:i:s') }}
                </p>
            </div>
            @endif

            <!-- Submit Button -->
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    حفظ الإعدادات
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateExchangeRate() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحديث...';
    btn.disabled = true;
    
    fetch('{{ route('control-style.shein.update-exchange-rate') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector('input[name="sar_to_egp_rate"]').value = data.rate;
            alert('تم تحديث سعر الصرف بنجاح: ' + data.rate + ' EGP');
        } else {
            alert('فشل تحديث سعر الصرف: ' + (data.message || 'خطأ غير معروف'));
        }
    })
    .catch(error => {
        alert('حدث خطأ: ' + error.message);
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}
</script>
@endsection
