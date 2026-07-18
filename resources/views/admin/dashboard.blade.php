@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h3 class="text-2xl font-black text-gray-900">مرحبًا بك في مركز الإدارة</h3>
                <p class="text-gray-600 mt-1">نظرة سريعة على أداء المتجر وأحدث التحديثات اليوم.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('control-style.products.create') }}" class="px-4 py-2 rounded-xl bg-gray-900 text-white font-bold text-sm">إضافة منتج</a>
                <a href="{{ route('control-style.orders.index') }}" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 font-semibold text-sm">إدارة الطلبات</a>
                <a href="{{ route('control-style.maintenance.index') }}" class="px-4 py-2 rounded-xl bg-amber-500 text-white font-bold text-sm">
                    <i class="fas fa-tools"></i> أدوات الصيانة
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">إجمالي الطلبات</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalOrders }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">إجمالي الإيرادات</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($totalRevenue) }} ج.م</p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">إجمالي المنتجات</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalProducts }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">إجمالي العملاء</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalCustomers }}</p>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-amber-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Recent Orders --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">أحدث الطلبات</h3>
            </div>
            <div class="p-6">
                @if($recentOrders->count())
                <div class="space-y-4">
                    @foreach($recentOrders as $order)
                    <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">#{{ $order->id }}</p>
                            <p class="text-xs text-gray-500">{{ $order->user?->name ?? 'زائر' }}</p>
                        </div>
                        <div class="text-left">
                            <p class="font-bold text-gray-900">{{ number_format($order->total) }} ج.م</p>
                            <span class="text-xs px-2 py-0.5 rounded-full
                                @if($order->status === 'delivered') bg-green-100 text-green-700
                                @elseif($order->status === 'pending') bg-amber-100 text-amber-700
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                @elseif($order->status === 'processing') bg-blue-100 text-blue-700
                                @elseif($order->status === 'confirmed') bg-indigo-100 text-indigo-700
                                @elseif($order->status === 'shipped') bg-cyan-100 text-cyan-700
                                @else bg-gray-100 text-gray-700 @endif">
                                @if($order->status === 'delivered') تم التسليم
                                @elseif($order->status === 'pending') قيد الانتظار
                                @elseif($order->status === 'cancelled') ملغي
                                @elseif($order->status === 'processing') قيد المعالجة
                                @elseif($order->status === 'confirmed') مؤكد
                                @elseif($order->status === 'shipped') تم الشحن
                                @else {{ $order->status }}
                                @endif
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-400 text-sm text-center py-4">لا توجد طلبات بعد</p>
                @endif
            </div>
        </div>

        {{-- Top Products --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">المنتجات الأكثر مبيعاً</h3>
            </div>
            <div class="p-6">
                @if($topProducts->count())
                <div class="space-y-4">
                    @foreach($topProducts as $product)
                    <div class="flex items-center gap-4 py-3 border-b border-gray-50 last:border-0">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name_ar }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <i class="fas fa-image text-sm"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 text-sm truncate">{{ $product->name_ar }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($product->sales_count) }} مبيع</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-400 text-sm text-center py-4">لا توجد منتجات بعد</p>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Orders by Status --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">الطلبات حسب الحالة</h3>
            </div>
            <div class="p-6">
                @if($ordersByStatus->count())
                <div class="space-y-3">
                    @foreach($ordersByStatus as $status => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">
                            @if($status === 'delivered') تم التسليم
                            @elseif($status === 'pending') قيد الانتظار
                            @elseif($status === 'cancelled') ملغي
                            @elseif($status === 'processing') قيد المعالجة
                            @elseif($status === 'confirmed') مؤكد
                            @elseif($status === 'shipped') تم الشحن
                            @elseif($status === 'returned') مرتجع
                            @else {{ $status }}
                            @endif
                        </span>
                        <span class="font-bold text-gray-900">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-400 text-sm text-center py-4">لا توجد بيانات</p>
                @endif
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">منتجات منخفضة المخزون</h3>
            </div>
            <div class="p-6">
                @if($lowStockProducts->count())
                <div class="space-y-3">
                    @foreach($lowStockProducts as $product)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <span class="text-sm text-gray-900">{{ $product->name_ar }}</span>
                        <span class="text-xs font-bold text-red-600">{{ $product->stock_quantity }} متبقي</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-400 text-sm text-center py-4">جميع المخزون في المستوى الطبيعي</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Pending Reviews --}}
    @if($pendingReviews->count())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">تقييمات في انتظار الموافقة</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($pendingReviews as $review)
                <div class="flex gap-4 py-3 border-b border-gray-50 last:border-0">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-semibold text-gray-900 text-sm">{{ $review->user?->name }}</span>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= $review->rating ? '' : ' text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-gray-600">{{ $review->comment_ar ?? $review->comment }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $review->product?->name_ar }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
