@extends('layouts.admin')

@section('title', 'رسائل الواتساب')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">رسائل الواتساب</h3>
        <a href="{{ route('control-style.whatsapp.index') }}" class="btn-secondary text-sm">
            <i class="fas fa-arrow-right"></i> العودة للمراقبة
        </a>
    </div>
    <div class="admin-card-body">
        {{-- Filters --}}
        <form method="GET" class="mb-4 flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">الحالة</label>
                <select name="status" class="w-40 p-2 border rounded-lg">
                    <option value="">الكل</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>أُرسلت</option>
                    <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>وصلت</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>فشلت</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">الرقم</label>
                <input type="text" name="phone" value="{{ request('phone') }}" placeholder="رقم الهاتف" class="w-40 p-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">من تاريخ</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-40 p-2 border rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">إلى تاريخ</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-40 p-2 border rounded-lg">
            </div>
            <button type="submit" class="btn-primary btn-primary-solid text-sm">
                <i class="fas fa-filter"></i> تصفية
            </button>
            <a href="{{ route('control-style.whatsapp.messages') }}" class="text-sm text-gray-600 hover:text-gray-800">إعادة تعيين</a>
        </form>

        {{-- Messages Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-sm font-bold">الرقم</th>
                        <th class="p-3 text-sm font-bold">الرسالة</th>
                        <th class="p-3 text-sm font-bold">الحالة</th>
                        <th class="p-3 text-sm font-bold">القالب</th>
                        <th class="p-3 text-sm font-bold">وقت الإرسال</th>
                        <th class="p-3 text-sm font-bold">وقت الوصول</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($messages as $message)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-sm font-mono">{{ $message->phone }}</td>
                        <td class="p-3 text-sm max-w-md">
                            <div class="truncate" title="{{ $message->message }}">
                                {{ Str::limit($message->message, 100) }}
                            </div>
                        </td>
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
                        <td class="p-3 text-sm">{{ $message->template_slug ?? '—' }}</td>
                        <td class="p-3 text-sm">{{ $message->sent_at ? $message->sent_at->format('Y-m-d H:i:s') : '—' }}</td>
                        <td class="p-3 text-sm">{{ $message->delivered_at ? $message->delivered_at->format('Y-m-d H:i:s') : '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-6 text-center text-gray-400">لا توجد رسائل</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-card-footer">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection
