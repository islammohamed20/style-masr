@extends('layouts.admin')

@section('title', "تفاصيل الطلب #{$order->order_number}")

@section('content')
<div class="space-y-4">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h3 class="text-lg font-bold text-gray-900">طلب رقم {{ $order->order_number }}</h3>
                <p class="text-sm text-gray-500">{{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <a href="{{ route('control-style.orders.edit', $order) }}" class="btn-primary btn-primary-gold">
                <i class="fas fa-pen"></i> تحديث الحالة
            </a>
        </div>
        <div class="admin-card-body">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 text-sm mb-6">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">العميل</span>
                    <span class="font-semibold">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">الهاتف</span>
                    <span class="font-semibold">{{ $order->shipping_phone }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">الحالة</span>
                    @php
                    $statusMap = ['pending'=>'قيد الانتظار','confirmed'=>'مؤكد','processing'=>'قيد المعالجة','shipped'=>'تم الشحن','delivered'=>'تم التسليم','cancelled'=>'ملغي','returned'=>'مرتجع'];
                    $statusClr = ['pending'=>'bg-amber-50 text-amber-700 border-amber-200','confirmed'=>'bg-blue-50 text-blue-700 border-blue-200','processing'=>'bg-indigo-50 text-indigo-700 border-indigo-200','shipped'=>'bg-cyan-50 text-cyan-700 border-cyan-200','delivered'=>'bg-emerald-50 text-emerald-700 border-emerald-200','cancelled'=>'bg-red-50 text-red-700 border-red-200','returned'=>'bg-orange-50 text-orange-700 border-orange-200'];
                    @endphp
                    <span class="badge-status {{ $statusClr[$order->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                        {{ $statusMap[$order->status] ?? $order->status }}
                    </span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">حالة الدفع</span>
                    @php
                    $payMap = ['pending'=>'معلق','paid'=>'مدفوع','failed'=>'فشل','refunded'=>'مسترجع'];
                    $payClr = ['pending'=>'bg-amber-50 text-amber-700 border-amber-200','paid'=>'bg-emerald-50 text-emerald-700 border-emerald-200','failed'=>'bg-red-50 text-red-700 border-red-200','refunded'=>'bg-orange-50 text-orange-700 border-orange-200'];
                    @endphp
                    <span class="badge-status {{ $payClr[$order->payment_status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                        {{ $payMap[$order->payment_status] ?? $order->payment_status }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm mb-5">
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">المحافظة</span>
                    <span class="font-semibold">{{ $order->shipping_governorate }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-xs block mb-1">المدينة</span>
                    <span class="font-semibold">{{ $order->shipping_city }}</span>
                </div>
                <div class="p-3 bg-gray-50 rounded-lg md:col-span-2">
                    <span class="text-gray-500 text-xs block mb-1">العنوان</span>
                    <span class="font-semibold">{{ $order->shipping_street_address }}</span>
                </div>
            </div>

            <h4 class="font-bold text-gray-900 mb-3">عناصر الطلب</h4>
            <div class="overflow-x-auto border border-gray-200 rounded-xl">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>المنتج</th>
                            <th>اللون</th>
                            <th>المقاس</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الإجمالي</th>
                            <th>المخزون</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        @php
                            $details = is_array($item->variant_details) ? $item->variant_details : [];
                            $variantName = $item->variant?->name_ar ?? '';

                            if (isset($details['color'])) {
                                $color = $details['color'];
                            } elseif ($variantName && str_contains($variantName, ' - ')) {
                                $color = explode(' - ', $variantName)[0];
                            } else {
                                $color = $variantName ?: '-';
                            }

                            if (isset($details['size'])) {
                                $size = $details['size'];
                            } elseif ($variantName && str_contains($variantName, ' - ')) {
                                $parts = explode(' - ', $variantName);
                                $size = $parts[1] ?? '-';
                            } else {
                                $size = $item->variant_label ?: '-';
                            }

                            $stockStatus = $item->variant?->stock_status ?? $item->product?->stock_status ?? 'out_of_stock';
                            $stockQuantity = $item->variant?->stock_quantity ?? $item->product?->stock_quantity ?? 0;
                            $manageStock = $item->product?->manage_stock ?? false;
                            $isAvailable = in_array($stockStatus, ['in_stock', 'instock', 'pre_order']) && (!$manageStock || $stockQuantity > 0);
                        @endphp
                        <tr>
                            <td>
                                <div>
                                    <span class="font-medium">{{ $item->product_name }}</span>
                                    @if($item->product_sku)
                                    <span class="text-xs text-gray-500 block">SKU: {{ $item->product_sku }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $color }}</td>
                            <td>{{ $size }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price) }} ج.م</td>
                            <td class="font-semibold">{{ number_format($item->subtotal) }} ج.م</td>
                            <td>
                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium border {{ $isAvailable ? 'text-green-700 bg-green-50 border-green-200' : 'text-red-700 bg-red-50 border-red-200' }}">
                                    {{ $isAvailable ? 'متوفر' : 'غير متوفر' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    @php($itemSheinUrl = $item->shein_url ?? data_get($item->product?->extra_data, 'shein_url'))
                                    @if($itemSheinUrl)
                                    <a href="{{ $itemSheinUrl }}" target="_blank"
                                       class="px-3 py-1 bg-pink-100 text-pink-700 rounded text-sm hover:bg-pink-200 transition">
                                        <i class="fas fa-external-link-alt"></i> SHEIN
                                    </a>
                                    @endif
                                    @if($item->product && $item->product->shein_product_id)
                                    <button onclick="checkOrderItemStock({{ $item->id }})"
                                            class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-sm hover:bg-blue-200 transition">
                                        <i class="fas fa-box"></i> المخزون
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 font-bold">
                            <td colspan="7" class="text-left">الإجمالي النهائي</td>
                            <td>{{ number_format($order->total) }} ج.م</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function checkOrderItemStock(orderItemId) {
    // Find the associated shein product and check stock
    alert('سيتم فحص المخزون للمنتج من SHEIN');
}
</script>
@endpush
@endsection
