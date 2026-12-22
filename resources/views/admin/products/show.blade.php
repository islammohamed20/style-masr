@extends('layouts.admin')

@section('title', $product->name_ar)

@section('content')
<div class="space-y-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="text-lg font-bold text-gray-900">{{ $product->name_ar }}</h3>
                <p class="text-sm text-gray-500">SKU: <span class="font-mono">{{ $product->sku }}</span></p>
            </div>
            <div class="action-group">
                @php
                    $sheinUrl = null;
                    if ($product->sheinProduct && $product->sheinProduct->shein_url) {
                        $sheinUrl = $product->sheinProduct->shein_url;
                    } elseif (!empty($product->extra_data['shein_url'])) {
                        $sheinUrl = $product->extra_data['shein_url'];
                    } elseif (str_starts_with($product->sku, 'SHEIN-')) {
                        $goodsId = str_replace('SHEIN-', '', $product->sku);
                        $otService = app(\App\Services\OtCommerceService::class);
                        $itemInfo = $otService->getItemFullInfo($goodsId, 'ar');
                        $sheinUrl = $itemInfo['info']['goods_url']
                            ?? "https://ar.shein.com/product/p-{$goodsId}.html";
                    }
                @endphp
                @if($sheinUrl)
                <a href="{{ $sheinUrl }}" target="_blank" rel="noopener" class="btn-outline">
                    <i class="fas fa-link"></i> رابط المنتج على SHEIN
                </a>
                @endif
                @if($product->slug)
                <a href="{{ route('products.show', $product->slug) }}" target="_blank" rel="noopener" class="btn-outline">
                    <i class="fas fa-globe"></i> عرض على الموقع
                </a>
                @endif
                <a href="{{ route('control-style.products.edit', $product) }}" class="btn-primary btn-primary-gold">
                    <i class="fas fa-edit"></i> تعديل
                </a>
                <a href="{{ route('control-style.products.index') }}" class="btn-outline">
                    <i class="fas fa-arrow-right"></i> رجوع
                </a>
            </div>
        </div>
        <div class="admin-card-body">
            @if($product->images->count())
            <div class="mb-4">
                <span class="text-gray-500 text-xs block mb-2">صور المنتج</span>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($product->images as $image)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $image->alt_text_ar ?? $product->name_ar }}"
                             class="w-full h-28 object-cover rounded-lg border border-gray-200">
                        @if($image->is_primary)
                        <span class="absolute bottom-1 left-1 text-[10px] bg-amber-500 text-white px-1.5 py-0.5 rounded">أساسي</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-sm mb-4">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">السعر النهائي</span>
                    <span class="font-bold text-gray-900">{{ number_format($product->final_price, 2) }} ج.م</span>
                    @if($product->sale_price)
                    <span class="text-red-500 line-through mr-2">{{ number_format($product->price, 2) }} ج.م</span>
                    @endif
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">التصنيف</span>
                    <span class="font-semibold">{{ $product->category?->name_ar ?? '—' }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">الماركة</span>
                    <span class="font-semibold">{{ $product->brand?->name_ar ?? '—' }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">المخزون</span>
                    <span class="font-semibold">{{ $product->stock_quantity }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">الحالة</span>
                    @if($product->status === 'published')
                    <span class="badge-status bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <i class="fas fa-circle text-emerald-500"></i> منشور
                    </span>
                    @else
                    <span class="badge-status bg-gray-100 text-gray-600 border border-gray-200">
                        <i class="fas fa-circle text-gray-400"></i> مسودة
                    </span>
                    @endif
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">حالة المخزون</span>
                    <span class="font-semibold">
                        @switch($product->stock_status)
                        @case('in_stock') متوفر @break
                        @case('out_of_stock') غير متوفر @break
                        @case('pre_order') طلب مسبق @break
                        @default {{ $product->stock_status }}
                        @endswitch
                    </span>
                </div>
            </div>

            @if(str_starts_with($product->sku, 'SHEIN-') && $product->cost)
            @php
                $settings = \App\Models\SheinSyncSetting::first();
                $rate = $settings->sar_to_egp_rate ?? 13.31;
                $markup = $settings->markup_percentage ?? 0;
                $baseConverted = $product->cost * $rate;
                $markupAmount = $baseConverted * ($markup / 100);
            @endphp
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg mb-4">
                <h4 class="text-sm font-bold text-blue-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-calculator"></i> تفاصيل التسعير (SHEIN)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
                    <div class="p-3 bg-white rounded-lg border border-blue-100">
                        <span class="text-gray-500 text-xs block mb-1">سعر الشراء الأصلي</span>
                        <span class="font-bold text-gray-900">{{ number_format($product->cost, 2) }} ر.س</span>
                    </div>
                    <div class="p-3 bg-white rounded-lg border border-blue-100">
                        <span class="text-gray-500 text-xs block mb-1">سعر الصرف ({{ $rate }})</span>
                        <span class="font-bold text-gray-900">{{ number_format($baseConverted, 2) }} ج.م</span>
                    </div>
                    <div class="p-3 bg-white rounded-lg border border-blue-100">
                        <span class="text-gray-500 text-xs block mb-1">نسبة الربح ({{ $markup }}%)</span>
                        <span class="font-bold text-amber-700">+ {{ number_format($markupAmount, 2) }} ج.م</span>
                    </div>
                    <div class="p-3 bg-white rounded-lg border border-blue-100">
                        <span class="text-gray-500 text-xs block mb-1">السعر النهائي</span>
                        <span class="font-bold text-emerald-700">{{ number_format($product->price, 2) }} ج.م</span>
                    </div>
                </div>
            </div>
            @endif

            @if($product->short_description_ar)
            <div class="p-3 bg-gray-50 rounded-lg text-sm text-gray-700 mb-3">
                <span class="text-gray-500 text-xs block mb-1">الوصف القصير</span>
                {{ $product->short_description_ar }}
            </div>
            @endif

            @if($product->description_ar)
            <div class="p-3 bg-gray-50 rounded-lg text-sm text-gray-700 leading-7">
                <span class="text-gray-500 text-xs block mb-1">الوصف</span>
                {{ $product->description_ar }}
            </div>
            @endif

            {{-- Shein Source Link --}}
            @if($product->sheinProduct)
            @php $sp = $product->sheinProduct; @endphp
            <div class="mt-4 p-3 rounded-lg border border-pink-200 bg-pink-50 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-pink-600 text-white text-xs font-bold">S</span>
                    <span class="text-sm font-semibold text-pink-800">مستورد من SHEIN</span>
                    <span class="text-xs text-gray-500 font-mono">{{ $sp->shein_item_id }}</span>
                </div>
                <div class="flex flex-wrap gap-2 mr-auto">
                    @if($sp->shein_url)
                    <a href="{{ $sp->shein_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-pink-600 text-white text-xs font-semibold rounded-lg hover:bg-pink-700 transition">
                        <i class="fas fa-external-link-alt"></i>
                        عرض في SHEIN
                    </a>
                    @endif
                    <a href="{{ route('control-style.shein.show', $sp) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 transition">
                        <i class="fas fa-eye"></i>
                        بيانات المنتج
                    </a>
                </div>
            </div>
            @elseif($product->shein_product_id)
            <div class="mt-4 p-3 rounded-lg border border-gray-200 bg-gray-50 text-sm text-gray-500">
                <i class="fas fa-link mr-1"></i> مرتبط بـ SheinProduct ID: {{ $product->shein_product_id }} (البيانات غير موجودة)
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
