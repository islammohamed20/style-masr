@extends('layouts.admin')

@section('title', 'إدارة البنرات')

@section('content')
<div x-data="crudIndex()">
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <form method="GET" class="filter-bar flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 بحث بعنوان البنر...">
                    <button type="submit" class="btn-primary btn-primary-solid">بحث</button>
                    @if(request('search'))
                    <a href="{{ route('control-style.banners.index') }}" class="btn-outline">إلغاء</a>
                    @endif
                </form>
                <a href="{{ route('control-style.banners.create') }}" class="btn-primary btn-primary-gold">
                    <i class="fas fa-plus"></i> إضافة بنر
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
                            <th>البنر</th>
                            <th>النوع</th>
                            <th>الموضع</th>
                            <th>الترتيب</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-8 rounded bg-gray-100 overflow-hidden flex-shrink-0">
                                        <img src="{{ asset('storage/' . $banner->image_desktop) }}" alt="" class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 truncate max-w-[200px]">{{ $banner->title_ar }}</p>
                                        <p class="text-xs text-gray-400 truncate max-w-[200px]">{{ $banner->link_url ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-600">{{ $banner->type ?? '—' }}</td>
                            <td class="text-gray-600">{{ $banner->position ?? '—' }}</td>
                            <td class="text-gray-600">{{ $banner->order }}</td>
                            <td>
                                @if($banner->is_active)
                                <span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fas fa-circle text-emerald-500"></i> نشط
                                </span>
                                @else
                                <span class="badge-status bg-red-50 text-red-700 border border-red-200">
                                    <i class="fas fa-circle text-red-500"></i> معطل
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('control-style.banners.show', $banner) }}" class="action-btn action-btn-show">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('control-style.banners.edit', $banner) }}" class="action-btn action-btn-edit">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <button type="button" class="action-btn action-btn-delete"
                                            @click='confirmDelete("{{ route('control-style.banners.destroy', $banner) }}", "حذف البنر {{ $banner->title_ar }}؟")'>
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                <i class="fas fa-image text-3xl mb-3 block"></i>
                                <p>لا توجد بنرات</p>
                                <a href="{{ route('control-style.banners.create') }}" class="text-amber-600 font-semibold mt-2 inline-block">أضف أول بنر الآن</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($banners->hasPages())
        <div class="admin-card-body border-t border-gray-100">
            {{ $banners->links() }}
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
</script>
@endpush
@endsection