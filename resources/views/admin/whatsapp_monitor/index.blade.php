@extends('layouts.admin')

@section('title', 'مراقبة الواتساب')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">مراقبة الواتساب</h3>
        <div class="flex gap-2">
            <a href="{{ route('control-style.whatsapp.templates.index') }}" class="btn-secondary text-sm">
                <i class="fas fa-file-alt"></i> قوالب الرسائل
            </a>
            <button onclick="refreshStatus()" class="btn-primary btn-primary-solid text-sm">
                <i class="fas fa-sync-alt"></i> تحديث الحالة
            </button>
            <button onclick="getQrCode()" class="btn-secondary text-sm">
                <i class="fas fa-qrcode"></i> QR Code
            </button>
        </div>
    </div>
    <div class="admin-card-body">
        {{-- Connection Status --}}
        <div class="grid !grid-cols-4 gap-4 mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">حالة الاتصال</span>
                    <span id="connection-badge" class="px-2 py-1 text-xs rounded-full {{ $connectionStatus['success'] && ($connectionStatus['data']['connected'] ?? false) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $connectionStatus['success'] && ($connectionStatus['data']['connected'] ?? false) ? 'متصل' : 'غير متصل' }}
                    </span>
                </div>
                <div class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $connectionStatus['data']['state'] ?? 'غير معروف' }}
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-sm text-gray-600">الإنستنس</div>
                <div class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $connectionStatus['data']['instance'] ?? 'N/A' }}
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-sm text-gray-600">اسم الملف الشخصي</div>
                <div class="mt-2 text-2xl font-bold text-gray-900 truncate">
                    {{ $connectionStatus['data']['profileName'] ?? 'N/A' }}
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <div class="text-sm text-gray-600">رقم الجهاز</div>
                <div class="mt-2 text-lg font-bold text-gray-900 truncate">
                    {{ $connectionStatus['data']['ownerJid'] ?? 'N/A' }}
                </div>
            </div>
        </div>

        {{-- Today's Statistics --}}
        <h4 class="text-md font-bold mb-4">إحصائيات اليوم</h4>
        <div class="grid !grid-cols-5 gap-4 mb-6">
            <div class="bg-blue-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-blue-700">{{ $todayStats['total'] }}</div>
                <div class="text-sm text-blue-600">الإجمالي</div>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-green-700">{{ $todayStats['sent'] }}</div>
                <div class="text-sm text-green-600">أُرسلت</div>
            </div>
            <div class="bg-emerald-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-emerald-700">{{ $todayStats['delivered'] }}</div>
                <div class="text-sm text-emerald-600">وصلت</div>
            </div>
            <div class="bg-red-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-red-700">{{ $todayStats['failed'] }}</div>
                <div class="text-sm text-red-600">فشلت</div>
            </div>
            <div class="bg-yellow-50 rounded-lg p-4 text-center">
                <div class="text-3xl font-bold text-yellow-700">{{ $todayStats['pending'] }}</div>
                <div class="text-sm text-yellow-600">قيد الانتظار</div>
            </div>
        </div>

        {{-- Risk Assessment --}}
        <h4 class="text-md font-bold mb-4">تقييم المخاطر</h4>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-700">مستوى الخطر:</span>
                    {!! \App\Services\WhatsappRiskService::levelBadge($riskAssessment['level']) !!}
                </div>
                <div class="text-sm text-gray-600">
                    نقاط الخطر: <span class="font-bold">{{ $riskAssessment['score'] }}/100</span>
                </div>
            </div>
            @if(!empty($riskAssessment['factors']))
            <div class="space-y-2">
                @foreach($riskAssessment['factors'] as $factor)
                <div class="flex items-start gap-2 p-2 rounded {{ $factor['severity'] === 'high' ? 'bg-red-50' : 'bg-yellow-50' }}">
                    <i class="fas fa-exclamation-triangle mt-0.5 {{ $factor['severity'] === 'high' ? 'text-red-500' : 'text-yellow-600' }}"></i>
                    <div>
                        <div class="text-sm font-medium {{ $factor['severity'] === 'high' ? 'text-red-700' : 'text-yellow-800' }}">{{ $factor['label'] }}</div>
                        <div class="text-xs {{ $factor['severity'] === 'high' ? 'text-red-600' : 'text-yellow-700' }}">{{ $factor['detail'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-sm text-green-600 flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                لا توجد مخاطر محددة
            </div>
            @endif
        </div>

        {{-- Last 7 Days Chart --}}
        <h4 class="text-md font-bold mb-4">آخر 7 أيام</h4>
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex items-end justify-between h-40 gap-2">
                @foreach($last7Days as $day)
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full bg-blue-200 rounded-t relative" style="height: {{ $day['count'] > 0 ? min(($day['count'] / max(collect($last7Days)->pluck('count')->max(), 1)) * 100, 100) : 5 }}%;">
                        @if($day['failed'] > 0)
                        <div class="absolute bottom-0 left-0 right-0 bg-red-400" style="height: {{ ($day['failed'] / max($day['count'], 1)) * 100 }}%;"></div>
                        @endif
                    </div>
                    <div class="text-xs text-gray-600 mt-2">{{ $day['label'] }}</div>
                    <div class="text-xs font-bold text-gray-900">{{ $day['count'] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Messages --}}
        <div class="flex items-center justify-between mb-4">
            <h4 class="text-md font-bold">الرسائل الأخيرة</h4>
            <a href="{{ route('control-style.whatsapp.messages') }}" class="text-sm text-amber-600 hover:text-amber-800">عرض الكل</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-sm font-bold">الرقم</th>
                        <th class="p-3 text-sm font-bold">الرسالة</th>
                        <th class="p-3 text-sm font-bold">الحالة</th>
                        <th class="p-3 text-sm font-bold">الوقت</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recentMessages as $message)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-sm">{{ $message->phone }}</td>
                        <td class="p-3 text-sm max-w-xs truncate">{{ Str::limit($message->message, 50) }}</td>
                        <td class="p-3 text-sm">
                            @if($message->status === 'sent')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">أُرسلت</span>
                            @elseif($message->status === 'delivered')
                                <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">وصلت</span>
                            @elseif($message->status === 'failed')
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">فشلت</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">قيد الانتظار</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm">{{ $message->created_at->format('H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-6 text-center text-gray-400">لا توجد رسائل</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- QR Code Modal --}}
<div id="qr-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">QR Code للاتصال</h3>
            <button onclick="closeQrModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="qr-content" class="text-center">
            <div class="flex items-center justify-center h-48">
                <i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function refreshStatus() {
    fetch('{{ route('control-style.whatsapp.refresh-status') }}')
        .then(res => res.json())
        .then(data => {
            if (data.connectionStatus.success) {
                const connected = data.connectionStatus.data.connected;
                const badge = document.getElementById('connection-badge');
                if (connected) {
                    badge.className = 'px-2 py-1 text-xs rounded-full bg-green-100 text-green-700';
                    badge.textContent = 'متصل';
                } else {
                    badge.className = 'px-2 py-1 text-xs rounded-full bg-red-100 text-red-700';
                    badge.textContent = 'غير متصل';
                }
            }
        });
}

function getQrCode() {
    document.getElementById('qr-modal').classList.remove('hidden');
    document.getElementById('qr-content').innerHTML = '<div class="flex items-center justify-center h-48"><i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i></div>';

    fetch('{{ route('control-style.whatsapp.qr-code') }}')
        .then(res => res.json())
        .then(data => {
            if (data.success && data.data && data.data.base64) {
                document.getElementById('qr-content').innerHTML = '<img src="' + data.data.base64 + '" alt="QR Code" class="mx-auto">';
            } else {
                document.getElementById('qr-content').innerHTML = '<div class="text-red-500">فشل في الحصول على QR Code</div>';
            }
        });
}

function closeQrModal() {
    document.getElementById('qr-modal').classList.add('hidden');
}
</script>
@endpush
@endsection
