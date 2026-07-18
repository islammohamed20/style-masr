@extends('layouts.admin')

@section('title', 'إدارة الكوبونات')

@section('content')
<div x-data="crudIndex()">
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <form method="GET" class="filter-bar flex-1">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 بحث بالكود أو الاسم...">
                    <button type="submit" class="btn-primary btn-primary-solid">بحث</button>
                    @if(request('search'))
                    <a href="{{ route('control-style.coupons.index') }}" class="btn-outline">إلغاء</a>
                    @endif
                </form>
                <a href="{{ route('control-style.coupons.create') }}" class="btn-primary btn-primary-gold">
                    <i class="fas fa-plus"></i> إضافة كوبون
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
                            <th>الكود</th>
                            <th>النوع</th>
                            <th>القيمة</th>
                            <th>الاستخدام</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $coupon)
                        <tr>
                            <td><span class="font-bold text-gray-900 font-mono">{{ $coupon->code }}</span></td>
                            <td class="text-gray-600">{{ $coupon->type === 'percentage' ? 'نسبة' : 'قيمة ثابتة' }}</td>
                            <td class="text-gray-700 font-semibold">{{ number_format($coupon->value, 2) }}{{ $coupon->type === 'percentage' ? '%' : ' ج.م' }}</td>
                            <td class="text-gray-600">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                            <td>
                                @if($coupon->is_active)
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
                                    <a href="{{ route('control-style.coupons.show', $coupon) }}" class="action-btn action-btn-show">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('control-style.coupons.edit', $coupon) }}" class="action-btn action-btn-edit">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <button type="button" class="action-btn action-btn-delete"
                                            @click='confirmDelete("{{ route('control-style.coupons.destroy', $coupon) }}", "حذف الكوبون {{ $coupon->code }}؟")'>
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                <i class="fas fa-ticket-alt text-3xl mb-3 block"></i>
                                <p>لا توجد كوبونات</p>
                                <a href="{{ route('control-style.coupons.create') }}" class="text-amber-600 font-semibold mt-2 inline-block">أضف أول كوبون الآن</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($coupons->hasPages())
        <div class="admin-card-body border-t border-gray-100">
            {{ $coupons->links() }}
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