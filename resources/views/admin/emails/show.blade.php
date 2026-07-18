@extends('layouts.admin')

@section('title', 'تفاصيل الإيميل')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">تفاصيل الإيميل</h3>
        <div class="flex items-center gap-2">
            @if($log->status === 'failed')
                <form action="{{ route('control-style.emails.resend', $log) }}" method="POST">
                    @csrf
                    <button class="btn-primary btn-primary-solid text-sm"><i class="fas fa-redo"></i> إعادة إرسال</button>
                </form>
            @endif
            <a href="{{ route('control-style.emails.index') }}" class="btn-outline text-sm">
                <i class="fas fa-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="admin-card-body space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-gray-500 mb-1">المستلم</label>
                <p class="font-semibold">{{ $log->recipient_name ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">البريد الإلكتروني</label>
                <p class="font-semibold">{{ $log->recipient_email }}</p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">الموضوع</label>
                <p class="font-semibold">{{ $log->subject }}</p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">القالب المستخدم</label>
                <p class="font-semibold">{{ $log->template_name ?? '—' }}</p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">الحالة</label>
                <p class="font-semibold">
                    @if($log->status === 'sent')
                        <span class="text-green-600">تم الإرسال</span>
                    @else
                        <span class="text-red-600">فشل</span>
                    @endif
                </p>
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">تاريخ الإرسال</label>
                <p class="font-semibold">{{ $log->created_at->translatedFormat('d M Y، h:i A') }}</p>
            </div>
        </div>

        @if($log->error_message)
            <div>
                <label class="block text-xs text-gray-500 mb-1">رسالة الخطأ</label>
                <p class="text-red-600 text-sm bg-red-50 p-3 rounded-xl">{{ $log->error_message }}</p>
            </div>
        @endif

        <div>
            <label class="block text-xs text-gray-500 mb-1">محتوى الإيميل</label>
            <div class="bg-gray-50 p-4 rounded-xl text-sm leading-relaxed whitespace-pre-wrap">{!! nl2br(e($log->body)) !!}</div>
        </div>
    </div>
</div>
@endsection
