@extends('layouts.admin')
@section('title', $coupon->code)
@section('content')
<div class="space-y-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $coupon->code }}</h3>
                <p class="text-sm text-gray-500">{{ $coupon->name_ar }}</p>
            </div>
            <div class="action-group">
                <a href="{{ route(''control-style.coupons.edit'', $coupon) }}" class="btn-primary btn-primary-gold"><i class="fas fa-edit"></i> تعديل</a>
                <a href="{{ route(''control-style.coupons.index'') }}" class="btn-outline"><i class="fas fa-arrow-right"></i> رجوع</a>
            </div>
        </div>
        <div class="admin-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm mb-4">
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">النوع</span><span class="font-semibold">{{ $coupon->type === ''percentage'' ? ''نسبة'' : ''قيمة ثابتة'' }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">القيمة</span><span class="font-semibold">{{ number_format($coupon->value, 2) }}{{ $coupon->type === ''percentage'' ? ''%'' : '' ج.م'' }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الاستخدام</span><span class="font-semibold">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? "∞" }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الحالة</span>@if($coupon->is_active)<span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="fas fa-circle text-emerald-500"></i> نشط</span>@else<span class="badge-status bg-red-50 text-red-700 border border-red-200"><i class="fas fa-circle text-red-500"></i> معطل</span>@endif</div>
            </div>
        </div>
    </div>
</div>
@endsection