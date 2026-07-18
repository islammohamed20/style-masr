@extends('layouts.admin')

@section('title', 'إرسال إيميل جديد')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">إرسال إيميل جديد</h3>
        <a href="{{ route('control-style.emails.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.emails.send') }}" x-data="emailCompose()">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">نوع المستلم *</label>
                    <select name="recipient_type" x-model="recipientType" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                        <option value="single">عميل محدد</option>
                        <option value="all">جميع العملاء</option>
                        <option value="customers">بريد إلكتروني مخصص</option>
                    </select>
                </div>

                <div x-show="recipientType === 'single'">
                    <label class="block text-sm font-bold text-gray-700 mb-1">اختر العميل *</label>
                    <select name="user_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                        <option value="">-- اختر عميل --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="recipientType === 'customers'">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">البريد الإلكتروني *</label>
                            <input type="email" name="recipient_email" x-model="recipientEmail" x-bind:required="recipientType === 'customers'" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" pattern="^[^@\s]+@[^@\s]+\.[^@\s]+$">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">الاسم</label>
                            <input type="text" name="recipient_name" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">استخدام قالب (اختياري)</label>
                    <select name="template_id" x-model="templateId" @change="loadTemplate" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                        <option value="">-- بدون قالب --</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }} ({{ $template->subject_ar }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">الموضوع *</label>
                    <input type="text" name="subject" x-model="subject" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">المحتوى *</label>
                    <textarea name="body" x-model="body" rows="12" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white font-mono text-sm" required></textarea>
                </div>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="submit" class="btn-primary btn-primary-solid">
                    <i class="fas fa-paper-plane"></i> إرسال
                </button>
                <a href="{{ route('control-style.emails.index') }}" class="btn-outline">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function emailCompose() {
    return {
        recipientType: 'single',
        recipientEmail: '',
        templateId: '',
        subject: '',
        body: '',
        templates: @json($templatesData),
        loadTemplate() {
            if (!this.templateId) return;
            const tpl = this.templates[this.templateId];
            if (tpl) {
                this.subject = tpl.subject_ar || tpl.subject_en || '';
                this.body = tpl.body_ar || tpl.body_en || '';
            }
        }
    }
}
</script>
@endpush
