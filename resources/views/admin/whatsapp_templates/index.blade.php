@extends('layouts.admin')

@section('title', 'قوالب رسائل الواتساب')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">قوالب رسائل الواتساب</h3>
        <div class="flex gap-2">
            <a href="{{ route('control-style.whatsapp.index') }}" class="btn-secondary text-sm">
                <i class="fas fa-tachometer-alt"></i> مراقبة الواتساب
            </a>
            <a href="{{ route('control-style.whatsapp.templates.create') }}" class="btn-primary btn-primary-solid text-sm">
                <i class="fas fa-plus"></i> قالب جديد
            </a>
        </div>
    </div>
    <div class="admin-card-body">
        @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-right">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="p-3 text-sm font-bold">الاسم</th>
                        <th class="p-3 text-sm font-bold">المعرّف (Slug)</th>
                        <th class="p-3 text-sm font-bold">الحدث</th>
                        <th class="p-3 text-sm font-bold">إرسال تلقائي</th>
                        <th class="p-3 text-sm font-bold">الحالة</th>
                        <th class="p-3 text-sm font-bold">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($templates as $template)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 text-sm font-medium">{{ $template->name }}</td>
                        <td class="p-3 text-sm"><code class="bg-gray-100 px-2 py-0.5 rounded">{{ $template->slug }}</code></td>
                        <td class="p-3 text-sm">
                            @if($template->trigger_event)
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">{{ $template->trigger_event }}</span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm">
                            @if($template->auto_send)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">نعم</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">لا</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm">
                            @if($template->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">نشط</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">معطّل</span>
                            @endif
                        </td>
                        <td class="p-3 text-sm">
                            <div class="flex gap-2">
                                <button onclick="openTestModal({{ $template->id }}, '{{ $template->name }}')" class="text-amber-600 hover:text-amber-800" title="اختبار">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                                <a href="{{ route('control-style.whatsapp.templates.edit', $template) }}" class="text-blue-600 hover:text-blue-800" title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('control-style.whatsapp.templates.destroy', $template) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-2 block"></i>
                            لا توجد قوالب بعد
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $templates->links() }}
    </div>
</div>

{{-- Test Modal --}}
<div id="test-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold">اختبار القالب</h3>
            <button onclick="closeTestModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="test-form" onsubmit="sendTest(event)">
            @csrf
            <input type="hidden" id="test-template-id" name="template_id">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">رقم الهاتف</label>
                <input type="text" id="test-phone" name="phone" placeholder="مثال: 01012345678" class="w-full p-2 border rounded-lg" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">البيانات (JSON اختياري)</label>
                <textarea id="test-data" name="data" placeholder='{"order_number":"123","total":"500"}' class="w-full p-2 border rounded-lg font-mono text-xs" rows="3"></textarea>
            </div>
            <div id="test-result" class="mb-4"></div>
            <button type="submit" class="btn-primary btn-primary-solid w-full">
                <i class="fab fa-whatsapp"></i> إرسال اختبار
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openTestModal(id, name) {
    document.getElementById('test-template-id').value = id;
    document.getElementById('test-modal').classList.remove('hidden');
}

function closeTestModal() {
    document.getElementById('test-modal').classList.add('hidden');
    document.getElementById('test-result').innerHTML = '';
}

function sendTest(event) {
    event.preventDefault();
    const id = document.getElementById('test-template-id').value;
    const phone = document.getElementById('test-phone').value;
    const dataRaw = document.getElementById('test-data').value;
    let data = {};
    if (dataRaw.trim()) {
        try { data = JSON.parse(dataRaw); } catch(e) {
            document.getElementById('test-result').innerHTML = '<div class="text-red-500 text-sm">JSON غير صالح</div>';
            return;
        }
    }

    document.getElementById('test-result').innerHTML = '<div class="text-gray-500 text-sm"><i class="fas fa-spinner fa-spin"></i> جاري الإرسال...</div>';

    fetch('{{ route("control-style.whatsapp.templates.test", "__ID__") }}'.replace('__ID__', id), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ phone: phone, data: data })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            document.getElementById('test-result').innerHTML = '<div class="text-green-600 text-sm"><i class="fas fa-check-circle"></i> تم الإرسال بنجاح</div>';
        } else {
            document.getElementById('test-result').innerHTML = '<div class="text-red-500 text-sm"><i class="fas fa-exclamation-circle"></i> ' + (result.error || 'فشل الإرسال') + '</div>';
        }
    })
    .catch(() => {
        document.getElementById('test-result').innerHTML = '<div class="text-red-500 text-sm">خطأ في الاتصال</div>';
    });
}
</script>
@endpush
@endsection
