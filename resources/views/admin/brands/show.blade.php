@extends('layouts.admin')
@section('title', $brand->name_ar)
@section('content')
<div class="space-y-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="text-lg font-bold text-gray-900">{{ $brand->name_ar }}</h3>
            <div class="action-group">
                <a href="{{ route(''control-style.brands.edit'', $brand) }}" class="btn-primary btn-primary-gold"><i class="fas fa-edit"></i> تعديل</a>
                <a href="{{ route(''control-style.brands.index'') }}" class="btn-outline"><i class="fas fa-arrow-right"></i> رجوع</a>
            </div>
        </div>
        <div class="admin-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm mb-4">
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">Slug</span><span class="font-semibold">{{ $brand->slug }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الموقع</span><span class="font-semibold">{{ $brand->website ?? "—" }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الترتيب</span><span class="font-semibold">{{ $brand->order }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الحالة</span>@if($brand->is_active)<span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="fas fa-circle text-emerald-500"></i> نشطة</span>@else<span class="badge-status bg-red-50 text-red-700 border border-red-200"><i class="fas fa-circle text-red-500"></i> معطلة</span>@endif</div>
            </div>
            @if($brand->description_ar)
            <div class="p-3 bg-gray-50 rounded-lg text-sm text-gray-700 leading-7"><span class="text-gray-500 text-xs block mb-1">الوصف</span>{{ $brand->description_ar }}</div>
            @endif
        </div>
    </div>
</div>
@endsection