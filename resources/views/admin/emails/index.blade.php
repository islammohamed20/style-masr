@extends('layouts.admin')

@section('title', 'سجل البريد الإلكتروني')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">سجل البريد الإلكتروني</h3>
        <a href="{{ route('control-style.emails.compose') }}" class="btn-primary btn-primary-solid text-sm">
            <i class="fas fa-paper-plane"></i> إرسال إيميل جديد
        </a>
    </div>
    <div class="admin-card-body p-0">
        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-sm font-bold">المستلم</th>
                        <th class="p-3 text-sm font-bold">الموضوع</th>
                        <th class="p-3 text-sm font-bold">القالب</th>
                        <th class="p-3 text-sm font-bold">الحالة</th>
                        <th class="p-3 text-sm font-bold">التاريخ</th>
                        <th class="p-3 text-sm font-bold">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($emails as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 text-sm">
                                <div>{{ $log->recipient_name ?? $log->recipient_email }}</div>
                                <div class="text-xs text-gray-400">{{ $log->recipient_email }}</div>
                            </td>
                            <td class="p-3 text-sm">{{ $log->subject }}</td>
                            <td class="p-3 text-sm">{{ $log->template_name ?? '—' }}</td>
                            <td class="p-3 text-sm">
                                @if($log->status === 'sent')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">تم الإرسال</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700" title="{{ $log->error_message }}">فشل</span>
                                @endif
                            </td>
                            <td class="p-3 text-sm text-gray-500">{{ $log->created_at->translatedFormat('d M Y، h:i A') }}</td>
                            <td class="p-3 text-sm">
                                <a href="{{ route('control-style.emails.show', $log) }}" class="text-amber-600 hover:text-amber-800 ml-2">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($log->status === 'failed')
                                    <form action="{{ route('control-style.emails.resend', $log) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="text-blue-500 hover:text-blue-700"><i class="fas fa-redo"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-gray-400">لا توجد إيميلات مرسلة بعد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-card-footer">
        {{ $emails->links() }}
    </div>
</div>
@endsection
