@extends('layouts.admin')

@section('title', 'إدارة التصنيفات')

@section('content')
<div x-data="crudIndex()">
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <form method="GET" class="filter-bar flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 بحث باسم التصنيف...">
                    <button type="submit" class="btn-primary btn-primary-solid">بحث</button>
                    @if(request('search'))
                    <a href="{{ route('control-style.categories.index') }}" class="btn-outline">إلغاء</a>
                    @endif
                </form>
                <a href="{{ route('control-style.categories.create') }}" class="btn-primary btn-primary-gold">
                    <i class="fas fa-plus"></i> إضافة تصنيف
                </a>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-body p-0">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>التصنيف الأب</th>
                            <th>الترتيب</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td class="font-semibold text-gray-900">{{ $category->name_ar }}</td>
                            <td class="text-gray-600">{{ $category->parent?->name_ar ?? '—' }}</td>
                            <td class="text-gray-600">{{ $category->order }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span id="status-badge-{{ $category->id }}"
                                          class="badge-status {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                        <i class="fas fa-circle {{ $category->is_active ? 'text-emerald-500' : 'text-red-500' }}"></i>
                                        <span id="status-text-{{ $category->id }}">{{ $category->is_active ? 'نشط' : 'معطل' }}</span>
                                    </span>
                                    <button type="button"
                                            class="action-btn {{ $category->is_active ? 'bg-yellow-50 text-yellow-700 border-yellow-200 hover:bg-yellow-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' }}"
                                            onclick="toggleCategoryStatus({{ $category->id }})"
                                            title="{{ $category->is_active ? 'تعطيل' : 'تنشيط' }}">
                                        <i class="fas {{ $category->is_active ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('control-style.categories.show', $category) }}" class="action-btn action-btn-show">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('control-style.categories.edit', $category) }}" class="action-btn action-btn-edit">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <button type="button" class="action-btn action-btn-delete"
                                            @click='confirmDelete("{{ route('control-style.categories.destroy', $category) }}", "حذف التصنيف {{ $category->name_ar }}؟")'>
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">
                                <i class="fas fa-folder-open text-3xl mb-3 block"></i>
                                <p>لا توجد تصنيفات</p>
                                <a href="{{ route('control-style.categories.create') }}" class="text-amber-600 font-semibold mt-2 inline-block">أضف أول تصنيف الآن</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
        <div class="admin-card-body border-t border-gray-100">
            {{ $categories->links() }}
        </div>
        @endif
    </div>

    @include('admin.partials.delete-modal')
</div>

@push('scripts')
<script>
function crudIndex() {
    return {
        deleteModal: { open: false, action: '', message: '' },
        confirmDelete(action, message) {
            this.deleteModal.action = action;
            this.deleteModal.message = message;
            this.deleteModal.open = true;
        }
    }
}

function toggleCategoryStatus(id) {
    const url = '/control-style/categories/' + id + '/toggle-active';
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(url, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const badge = document.getElementById('status-badge-' + id);
            const text = document.getElementById('status-text-' + id);
            const btn = badge.nextElementSibling;
            const icon = btn.querySelector('i');

            if (data.is_active) {
                badge.className = 'badge-status bg-emerald-50 text-emerald-700 border border-emerald-200';
                badge.querySelector('i').className = 'fas fa-circle text-emerald-500';
                text.textContent = 'نشط';
                btn.className = 'action-btn bg-yellow-50 text-yellow-700 border-yellow-200 hover:bg-yellow-100';
                btn.title = 'تعطيل';
                icon.className = 'fas fa-toggle-off';
            } else {
                badge.className = 'badge-status bg-red-50 text-red-700 border border-red-200';
                badge.querySelector('i').className = 'fas fa-circle text-red-500';
                text.textContent = 'معطل';
                btn.className = 'action-btn bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100';
                btn.title = 'تنشيط';
                icon.className = 'fas fa-toggle-on';
            }

            // Optional flash hint
            const hint = document.createElement('div');
            hint.textContent = data.message;
            hint.style.cssText = 'position:fixed;bottom:1rem;left:50%;transform:translateX(-50%);background:#1f2937;color:#fff;padding:.5rem 1.25rem;border-radius:.75rem;font-size:.8rem;font-weight:600;z-index:300;opacity:0;transition:opacity .3s;pointer-events:none;';
            document.body.appendChild(hint);
            requestAnimationFrame(() => hint.style.opacity = '1');
            setTimeout(() => { hint.style.opacity = '0'; setTimeout(() => hint.remove(), 300); }, 1500);
        }
    })
    .catch(err => {
        console.error(err);
        alert('حدث خطأ، يرجى المحاولة مرة أخرى');
    });
}
</script>
@endpush
@endsection
