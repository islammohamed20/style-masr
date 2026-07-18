@extends('layouts.admin')

@section('title', 'منتجات SHEIN - ' . $category->name_ar)

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('control-style.shein.index') }}" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-arrow-right"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold">منتجات {{ $category->name_ar }}</h1>
                    <p class="text-gray-600 text-sm">{{ $category->name_en }}</p>
                </div>
            </div>
            <form action="{{ route('control-style.shein.category.sync', $category) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="limit" value="50">
                <button type="submit" class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                    <i class="fas fa-sync"></i> مزامنة
                </button>
            </form>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث عن منتج..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">الكل</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
            </select>
            <select name="stock" class="px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">الكل</option>
                <option value="in_stock" {{ request('stock') === 'in_stock' ? 'selected' : '' }}>متوفر</option>
                <option value="out_of_stock" {{ request('stock') === 'out_of_stock' ? 'selected' : '' }}>غير متوفر</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-search"></i> بحث
            </button>
            <a href="{{ route('control-style.shein.category.products', $category) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                إعادة تعيين
            </a>
        </form>
    </div>

    {{-- Products Grid --}}
    @if($products->count() > 0)
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden hover:shadow-lg transition group">
            <div class="relative">
                <img src="{{ $product->image }}" 
                     alt="{{ $product->name_ar }}"
                     class="w-full aspect-[3/4] object-cover group-hover:scale-105 transition">
                @if(!$product->is_active)
                <div class="absolute top-2 left-2 bg-gray-500 text-white text-xs px-2 py-1 rounded">غير نشط</div>
                @endif
                @if(!$product->in_stock)
                <div class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded">نفذت الكمية</div>
                @endif
            </div>
            <div class="p-3">
                <h3 class="font-medium text-sm mb-1 line-clamp-2">{{ $product->name_ar }}</h3>
                <p class="text-xs text-gray-500 mb-2">{{ $product->name_en }}</p>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-bold text-blue-600">{{ number_format($product->price_egp, 2) }} EGP</span>
                    <span class="text-xs text-gray-400">{{ $product->original_price }} {{ $product->original_currency }}</span>
                </div>
                <div class="flex gap-1">
                    <a href="{{ $product->shein_url }}" target="_blank" class="flex-1 text-center px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs hover:bg-gray-200 transition">
                        <i class="fas fa-external-link-alt"></i> SHEIN
                    </a>
                    <button onclick="checkStock({{ $product->id }})" class="flex-1 px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs hover:bg-blue-200 transition">
                        <i class="fas fa-box"></i> المخزون
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">{{ $products->withQueryString()->links() }}</div>
    @else
    <div class="bg-white p-12 rounded-lg shadow border border-gray-100 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-box-open text-gray-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">لا توجد منتجات</h3>
        <p class="text-gray-500 mb-4">قم بمزامنة المنتجات من SHEIN لهذا التصنيف</p>
        <form action="{{ route('control-style.shein.category.sync', $category) }}" method="POST" class="inline">
            @csrf
            <input type="hidden" name="limit" value="50">
            <button type="submit" class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition">
                <i class="fas fa-sync"></i> مزامنة الآن
            </button>
        </form>
    </div>
    @endif
</div>

@push('scripts')
<script>
function checkStock(productId) {
    fetch(`/control-style/shein/${productId}/check-stock`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('فشل فحص المخزون: ' + data.message);
        }
    })
    .catch(error => {
        alert('حدث خطأ أثناء فحص المخزون');
    });
}
</script>
@endpush
@endsection
