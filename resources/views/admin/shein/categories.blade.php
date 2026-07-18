@extends('layouts.admin')

@section('title', 'تصنيفات SHEIN - لوحة التحكم')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-pink-600 rounded-xl flex items-center justify-center text-white text-xl">
                    <i class="fas fa-folder-tree"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">تصنيفات SHEIN</h1>
                    <p class="text-gray-600 text-sm">جميع التصنيفات المتاحة من SHEIN API</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('control-style.shein.index') }}" class="px-4 py-2 bg-gray-900 text-white rounded-lg font-medium hover:bg-gray-800 transition">
                    <i class="fas fa-arrow-right"></i> العودة
                </a>
            </div>
        </div>
    </div>

    {{-- Categories List --}}
    @if($categories && count($categories) > 0)
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold">قائمة التصنيفات ({{ count($categories) }})</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categories as $category)
                @php
                    $categoryId = $category['id'] ?? $category['CategoryId'] ?? $category['category_id'] ?? '';
                    $categoryName = $category['name'] ?? $category['Name'] ?? $category['category_name'] ?? 'بدون اسم';
                    $categorySlug = strtolower(str_replace(' ', '-', $categoryName));
                    $sheinUrl = "https://www.shein.com/{$categorySlug}-cc-{$categoryId}.html";
                @endphp
                <div class="border border-gray-200 rounded-lg p-4 hover:border-pink-500 hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-2">
                        <h3 class="font-semibold text-gray-900">{{ $categoryName }}</h3>
                        <span class="text-xs bg-pink-100 text-pink-600 px-2 py-1 rounded">
                            {{ $categoryId }}
                        </span>
                    </div>
                    <div class="space-y-2">
                        <a href="{{ $sheinUrl }}" target="_blank" class="block text-sm text-blue-600 hover:underline">
                            <i class="fas fa-external-link-alt"></i> عرض في SHEIN
                        </a>
                        <a href="{{ route('control-style.shein.index', ['category' => $categoryId]) }}" class="block text-sm text-pink-600 hover:underline">
                            <i class="fas fa-shopping-bag"></i> جلب المنتجات
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-folder-open text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد تصنيفات</h3>
        <p class="text-gray-500 mb-4">لم يتم العثور على تصنيفات من SHEIN API</p>
    </div>
    @endif
</div>
@endsection
