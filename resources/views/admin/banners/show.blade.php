@extends('layouts.admin')
@section('title', $banner->title_ar)
@section('content')
<div class="space-y-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $banner->title_ar }}</h3>
                <p class="text-sm text-gray-500">{{ $banner->link_url ?? "—" }}</p>
            </div>
            <div class="action-group">
                <a href="{{ route('control-style.banners.edit', $banner) }}" class="btn-primary btn-primary-gold"><i class="fas fa-edit"></i> تعديل</a>
                <a href="{{ route('control-style.banners.index') }}" class="btn-outline"><i class="fas fa-arrow-right"></i> رجوع</a>
            </div>
        </div>
        <div class="admin-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <span class="text-gray-500 text-xs block mb-1">صورة الديسكتوب</span>
                    <img src="{{ asset('storage/' . $banner->image_desktop) }}" alt="banner" class="rounded-lg border border-gray-200 max-h-48 object-cover w-full">
                </div>
                <div>
                    <span class="text-gray-500 text-xs block mb-1">صورة الموبايل</span>
                    @if($banner->image_mobile)
                    <img src="{{ asset('storage/' . $banner->image_mobile) }}" alt="banner" class="rounded-lg border border-gray-200 max-h-48 object-cover w-full">
                    @else
                    <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-gray-400">لا توجد صورة</div>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">النوع</span><span class="font-semibold">{{ $banner->type }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الموضع</span><span class="font-semibold">{{ $banner->position }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الترتيب</span><span class="font-semibold">{{ $banner->order }}</span></div>
                <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500 text-xs block mb-1">الحالة</span>@if($banner->is_active)<span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200"><i class="fas fa-circle text-emerald-500"></i> نشط</span>@else<span class="badge-status bg-red-50 text-red-700 border border-red-200"><i class="fas fa-circle text-red-500"></i> معطل</span>@endif</div>
            </div>
            @if($banner->description_ar)
            <div class="mt-3 p-3 bg-gray-50 rounded-lg text-sm text-gray-700 leading-7"><span class="text-gray-500 text-xs block mb-1">الوصف</span>{{ $banner->description_ar }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
