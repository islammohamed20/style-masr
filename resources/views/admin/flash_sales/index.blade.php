@extends('layouts.admin')

@section('title', 'عروض فلاش')

@section('content')
<div x-data="crudIndex()">
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <div class="flex-1"></div>
                <a href="{{ route('control-style.flash_sales.create') }}" class="btn-primary btn-primary-gold">
                    <i class="fas fa-plus"></i> إضافة عرض فلاش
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
                            <th>المنتج</th>
                            <th>سعر البيع</th>
                            <th>الكمية المحدودة</th>
                            <th>تم البيع</th>
                            <th>يبدأ</th>
                            <th>ينتهي</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($flashSales as $flashSale)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    @if($flashSale->product->primary_image)
                                    <img src="{{ asset('storage/' . $flashSale->product->primary_image) }}" class="w-10 h-10 rounded object-cover">
                                    @endif
                                    <span>{{ $flashSale->product->name_ar }}</span>
                                </div>
                            </td>
                            <td class="font-poppins text-gold-600">{{ number_format($flashSale->sale_price, 0) }} ج.م</td>
                            <td>{{ $flashSale->quantity_limit ?? 'غير محدود' }}</td>
                            <td class="font-poppins">{{ $flashSale->sold_count }}</td>
                            <td class="text-sm">{{ $flashSale->starts_at ? $flashSale->starts_at->format('Y-m-d H:i') : 'فوري' }}</td>
                            <td class="text-sm">{{ $flashSale->ends_at ? $flashSale->ends_at->format('Y-m-d H:i') : 'دائم' }}</td>
                            <td>
                                <span class="status-badge {{ $flashSale->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $flashSale->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-1">
                                    <a href="{{ route('control-style.flash_sales.edit', $flashSale) }}" class="btn-action btn-action-edit" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('control-style.flash_sales.destroy', $flashSale) }}" class="inline" onsubmit="return confirm('متأكد من الحذف؟')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-500">لا توجد عروض فلاش حتى الآن</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        {{ $flashSales->links() }}
    </div>
</div>
@endsection
