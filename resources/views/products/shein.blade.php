@extends('layouts.app')

@section('title', 'منتجات SHEIN')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">منتجات SHEIN</h1>
        <p class="text-gray-600">تصفح المنتجات المجلوبة من SHEIN</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filters --}}
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                <h2 class="font-semibold text-lg mb-4">تصفية</h2>
                
                {{-- Categories --}}
                <div class="mb-6">
                    <h3 class="font-medium mb-3">التصنيفات</h3>
                    <div class="space-y-2">
                        <a href="{{ route('products.index', ['source' => 'shein']) }}" 
                           class="block text-sm {{ !request('category') ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-gray-900' }}">
                            جميع التصنيفات
                        </a>
                        @foreach($categories as $cat)
                        <a href="{{ route('products.index', ['source' => 'shein', 'category' => $cat->id]) }}" 
                           class="block text-sm {{ request('category') == $cat->id ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-gray-900' }}">
                            {{ $cat->name_ar }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Stock Filter --}}
                <div class="mb-6">
                    <h3 class="font-medium mb-3">المخزون</h3>
                    <div class="space-y-2">
                        <a href="{{ route('products.index', ['source' => 'shein', 'stock' => 'in_stock']) }}" 
                           class="block text-sm {{ request('stock') === 'in_stock' ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-gray-900' }}">
                            متوفر فقط
                        </a>
                    </div>
                </div>

                {{-- Sorting --}}
                <div>
                    <h3 class="font-medium mb-3">الترتيب</h3>
                    <select onchange="window.location.href=this.value" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="{{ route('products.index', ['source' => 'shein', 'sort' => 'newest']) }}" {{ request('sort') === 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="{{ route('products.index', ['source' => 'shein', 'sort' => 'price_low']) }}" {{ request('sort') === 'price_low' ? 'selected' : '' }}>السعر: من الأقل</option>
                        <option value="{{ route('products.index', ['source' => 'shein', 'sort' => 'price_high']) }}" {{ request('sort') === 'price_high' ? 'selected' : '' }}>السعر: من الأعلى</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="flex-1">
            @if($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition group">
                    <div class="relative">
                        <img src="{{ $product->image }}" 
                             alt="{{ $product->name_ar }}"
                             class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition">
                        @if(!$product->in_stock)
                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded">نفذت الكمية</div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-1 line-clamp-2">{{ $product->name_ar }}</h3>
                        <p class="text-sm text-gray-500 mb-2">{{ $product->name_en }}</p>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-lg font-bold text-blue-600">{{ number_format($product->price_egp, 2) }} EGP</span>
                            <span class="text-xs text-gray-400">{{ $product->original_price }} {{ $product->original_currency }}</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ $product->shein_url }}" target="_blank" 
                               class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition">
                                <i class="fas fa-external-link-alt"></i> SHEIN
                            </a>
                            @if($product->in_stock)
                            <button class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700 transition">
                                <i class="fas fa-shopping-cart"></i> أضف للسلة
                            </button>
                            @else
                            <button disabled class="flex-1 px-3 py-2 bg-gray-300 text-gray-500 rounded-lg text-sm cursor-not-allowed">
                                غير متوفر
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">{{ $products->withQueryString()->links() }}</div>
            @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-box-open text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد منتجات</h3>
                <p class="text-gray-500">جرب تغيير خيارات التصفية</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
