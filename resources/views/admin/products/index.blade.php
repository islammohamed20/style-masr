@extends('layouts.admin')

@section('title', 'إدارة المنتجات')

@section('content')
<div x-data="productsIndex()">
    {{-- Filter + Actions --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <div class="flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
                <form method="GET" class="filter-bar flex-1" id="productsFilterForm">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 بحث بالاسم أو SKU...">
                    <select name="status">
                        <option value="">كل الحالات</option>
                        <option value="draft" @selected(request('status') === 'draft')">مسودة</option>
                        <option value="published" @selected(request('status') === 'published')">منشور</option>
                    </select>
                    <select name="category">
                        <option value="">كل التصنيفات</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name_ar }}</option>
                        @endforeach
                    </select>
                    <select name="per_page" onchange="document.getElementById('productsFilterForm').submit()">
                        <option value="50" @selected(request('per_page', 50) == 50)>50 منتج</option>
                        <option value="80" @selected(request('per_page') == 80)>80 منتج</option>
                        <option value="100" @selected(request('per_page') == 100)>100 منتج</option>
                    </select>
                    <button type="submit" class="btn-primary btn-primary-solid">تصفية</button>
                    @if(request()->anyFilled(['search', 'status', 'per_page', 'category']))
                    <a href="{{ route('control-style.products.index') }}" class="btn-outline">إلغاء الفلاتر</a>
                    @endif
                </form>
                <div class="flex items-center gap-3">
                    <button type="button" @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'btn-primary btn-primary-solid' : 'btn-outline'" class="btn-primary">
                        <i class="fas fa-th-large"></i> Grid
                    </button>
                    <button type="button" @click="viewMode = 'list'" :class="viewMode === 'list' ? 'btn-primary btn-primary-solid' : 'btn-outline'" class="btn-primary">
                        <i class="fas fa-list"></i> List
                    </button>
                    <a href="{{ route('control-style.products.create') }}" class="btn-primary btn-primary-gold">
                        <i class="fas fa-plus"></i> إضافة منتج
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Select All Bar --}}
    <div class="flex items-center gap-3 mb-3 px-2" x-show="viewMode === 'grid'">
        <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" @change="toggleSelectAll" :checked="allSelected" class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
            <span class="text-sm font-medium text-gray-700">تحديد الكل</span>
        </label>
        <span class="text-xs text-gray-500" x-show="selectedCount > 0">
            (<span x-text="selectedCount"></span> منتج محدد)
        </span>
        <button type="button" x-show="selectedCount > 0" @click='confirmDelete("{{ route("control-style.products.bulk-delete") }}", "حذف " + selectedCount + " منتج محدد؟")'
                class="ml-auto btn-outline text-red-600 hover:text-red-700 text-sm py-1 px-3">
            <i class="fas fa-trash-alt"></i> حذف الكل
        </button>
    </div>

    {{-- Grid View --}}
    <div x-show="viewMode === 'grid'" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-3">
        @forelse($products as $product)
        <div class="admin-card hover:shadow-lg transition-shadow" :class="{ 'ring-2 ring-amber-500': selectedProducts.includes('{{ $product->id }}') }">
            <div class="absolute top-2 left-2 z-10">
                <input type="checkbox" value="{{ $product->id }}" @change="toggleProduct('{{ $product->id }}')" :checked="selectedProducts.includes('{{ $product->id }}')" class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500 product-checkbox">
            </div>
            <div class="relative aspect-square bg-gray-100 rounded-t-xl overflow-hidden">
                @if($product->images && $product->images->count())
                    @php
                        $imgPath = $product->images->first()->thumbnail_path ?? $product->images->first()->image_path;
                        $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                    @endphp
                    <img src="{{ $imgUrl }}"
                         alt="{{ $product->name_ar }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <i class="fas fa-image text-4xl"></i>
                    </div>
                @endif
                <div class="absolute top-2 right-2">
                    @if($product->status === 'published')
                    <span class="bg-emerald-500 text-white text-xs px-2 py-1 rounded-full">منشور</span>
                    @else
                    <span class="bg-gray-500 text-white text-xs px-2 py-1 rounded-full">مسودة</span>
                    @endif
                </div>
            </div>
            <div class="p-3">
                <h3 class="font-semibold text-gray-900 truncate mb-1">{{ $product->name_ar }}</h3>
                <p class="text-xs text-gray-400 mb-2">SKU: {{ $product->sku }}</p>
                <div class="flex items-center justify-between mb-3">
                    <span class="font-bold text-gray-900">{{ number_format($product->final_price) }} ج.م</span>
                    <span class="text-xs @if($product->stock_quantity <= 5 && $product->stock_quantity > 0) text-amber-600 @elseif($product->stock_quantity == 0) text-red-600 @else text-gray-600 @endif">
                        {{ $product->stock_quantity }}
                    </span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('control-style.products.show', $product) }}" class="flex-1 text-center btn-outline text-sm py-2">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('control-style.products.edit', $product) }}" class="flex-1 text-center btn-primary btn-primary-solid text-sm py-2">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button" @click='confirmDelete("{{ route('control-style.products.destroy', $product) }}", "حذف المنتج {{ $product->name_ar }}؟")'
                            class="flex-1 text-center btn-outline text-sm py-2 text-red-600 hover:text-red-700">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-400">
            <i class="fas fa-box-open text-3xl mb-3 block"></i>
            <p>لا توجد منتجات</p>
            <a href="{{ route('control-style.products.create') }}" class="text-amber-600 font-semibold mt-2 inline-block">أضف أول منتج الآن</a>
        </div>
        @endforelse
    </div>

    {{-- List View --}}
    <div x-show="viewMode === 'list'" class="admin-card">
        <div class="admin-card-body p-4 flex items-center gap-3 border-b border-gray-100">
            <span class="text-sm text-gray-500" x-show="selectedCount > 0">
                (<span x-text="selectedCount"></span> منتج محدد)
            </span>
            <button type="button" x-show="selectedCount > 0" @click='confirmDelete("{{ route("control-style.products.bulk-delete") }}", "حذف " + selectedCount + " منتج محدد؟")'
                    class="ml-auto btn-outline text-red-600 hover:text-red-700 text-sm py-1 px-3">
                <i class="fas fa-trash-alt"></i> حذف الكل
            </button>
        </div>
        <div class="admin-card-body p-0">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="w-10">
                                <input type="checkbox" @change="toggleSelectAll" :checked="allSelected" class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500">
                            </th>
                            <th>المنتج</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>المخزون</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr :class="{ 'ring-2 ring-amber-500': selectedProducts.includes('{{ $product->id }}') }">
                            <td>
                                <input type="checkbox" value="{{ $product->id }}" @change="toggleProduct('{{ $product->id }}')" :checked="selectedProducts.includes('{{ $product->id }}')" class="w-4 h-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500 product-checkbox">
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if($product->images && $product->images->count())
                                    @php
                                        $imgPath = $product->images->first()->thumbnail_path ?? $product->images->first()->image_path;
                                        $imgUrl = str_starts_with($imgPath, 'http') ? $imgPath : asset('storage/' . $imgPath);
                                    @endphp
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover">
                                    </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 truncate max-w-[200px]">{{ $product->name_ar }}</p>
                                        <p class="text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-600">{{ $product->category?->name_ar ?? '—' }}</td>
                            <td class="font-bold text-gray-900 whitespace-nowrap">{{ number_format($product->final_price) }} ج.م</td>
                            <td>
                                @if($product->stock_quantity <= 5 && $product->stock_quantity > 0)
                                <span class="text-amber-600 font-semibold">{{ $product->stock_quantity }}</span>
                                @elseif($product->stock_quantity == 0)
                                <span class="text-red-600 font-semibold">نفذ</span>
                                @else
                                <span class="text-gray-700">{{ $product->stock_quantity }}</span>
                                @endif
                            </td>
                            <td>
                                @if($product->status === 'published')
                                <span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <i class="fas fa-circle text-emerald-500"></i> منشور
                                </span>
                                @else
                                <span class="badge-status bg-gray-100 text-gray-600 border border-gray-200">
                                    <i class="fas fa-circle text-gray-400"></i> مسودة
                                </span>
                                @endif
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($product->sheinProduct && $product->sheinProduct->shein_url)
                                    <a href="{{ $product->sheinProduct->shein_url }}" target="_blank" rel="noopener" class="action-btn" style="background:#fde7f3;color:#be185d;border:1px solid #f9a8d4;">
                                        <i class="fas fa-link"></i> رابط المنتج من شي أن
                                    </a>
                                    @endif
                                    <a href="{{ route('control-style.products.show', $product) }}" class="action-btn action-btn-show">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('control-style.products.edit', $product) }}" class="action-btn action-btn-edit">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                    <button type="button" class="action-btn action-btn-delete"
                                            @click='confirmDelete("{{ route('control-style.products.destroy', $product) }}", "حذف المنتج {{ $product->name_ar }}؟")'>
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                <i class="fas fa-box-open text-3xl mb-3 block"></i>
                                <p>لا توجد منتجات</p>
                                <a href="{{ route('control-style.products.create') }}" class="text-amber-600 font-semibold mt-2 inline-block">أضف أول منتج الآن</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
        <div class="admin-card-body border-t border-gray-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    {{-- Delete Modal --}}
    @include('admin.partials.delete-modal')
</div>

@push('scripts')
<script>
function productsIndex() {
    return {
        viewMode: 'list',
        selectedProducts: [],
        get allSelected() {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            return checkboxes.length > 0 && this.selectedProducts.length === checkboxes.length;
        },
        get selectedCount() {
            return this.selectedProducts.length;
        },
        toggleSelectAll() {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            if (this.allSelected) {
                this.selectedProducts = [];
            } else {
                this.selectedProducts = Array.from(checkboxes).map(cb => cb.value);
            }
        },
        toggleProduct(id) {
            if (this.selectedProducts.includes(id)) {
                this.selectedProducts = this.selectedProducts.filter(pid => pid !== id);
            } else {
                this.selectedProducts.push(id);
            }
        },
        deleteModal: { open: false, action: '', message: '' },
        confirmDelete(action, message) {
            this.deleteModal.action = action;
            this.deleteModal.message = message;
            this.deleteModal.open = true;
        },
        executeDelete() {
            if (this.deleteModal.action.includes('bulk-delete')) {
                fetch(this.deleteModal.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ ids: this.selectedProducts })
                }).then(() => window.location.href = '{{ route("control-style.products.index") }}');
            } else {
                fetch(this.deleteModal.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                }).then(() => window.location.href = '{{ route("control-style.products.index") }}');
            }
        }
    }
}
</script>
@endpush
@endsection
