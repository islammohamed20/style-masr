@extends('layouts.admin')

@section('title', 'إدارة الطلبات')

@section('content')
<div x-data="ordersIndex()">
    {{-- Filter --}}
    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" class="filter-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 رقم الطلب / العميل / الهاتف...">
                <select name="status">
                    <option value="">كل الحالات</option>
                    @foreach(['pending'=>'قيد الانتظار','confirmed'=>'مؤكد','processing'=>'قيد المعالجة','shipped'=>'تم الشحن','delivered'=>'تم التسليم','cancelled'=>'ملغي','returned'=>'مرتجع'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="payment_status">
                    <option value="">كل حالات الدفع</option>
                    @foreach(['pending'=>'معلق','paid'=>'مدفوع','failed'=>'فشل','refunded'=>'مسترجع'] as $val => $label)
                    <option value="{{ $val }}" @selected(request('payment_status') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary btn-primary-solid">تصفية</button>
                @if(request()->anyFilled(['search', 'status', 'payment_status']))
                <a href="{{ route('control-style.orders.index') }}" class="btn-outline">إلغاء الفلاتر</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="admin-card">
        <div class="admin-card-body p-0">
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>العميل</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>الدفع</th>
                            <th>التاريخ</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="font-bold text-gray-900">#{{ $order->order_number }}</td>
                            <td class="text-gray-700">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</td>
                            <td class="font-bold text-gray-900 whitespace-nowrap">{{ number_format($order->total) }} ج.م</td>
                            <td>
                                @php
                                $statusColors = [
                                    'pending' => ['bg-amber-50', 'text-amber-700', 'border-amber-200', 'fa-clock', 'text-amber-500'],
                                    'confirmed' => ['bg-blue-50', 'text-blue-700', 'border-blue-200', 'fa-check-circle', 'text-blue-500'],
                                    'processing' => ['bg-indigo-50', 'text-indigo-700', 'border-indigo-200', 'fa-spinner', 'text-indigo-500'],
                                    'shipped' => ['bg-cyan-50', 'text-cyan-700', 'border-cyan-200', 'fa-truck', 'text-cyan-500'],
                                    'delivered' => ['bg-emerald-50', 'text-emerald-700', 'border-emerald-200', 'fa-check-double', 'text-emerald-500'],
                                    'cancelled' => ['bg-red-50', 'text-red-700', 'border-red-200', 'fa-times-circle', 'text-red-500'],
                                    'returned' => ['bg-orange-50', 'text-orange-700', 'border-orange-200', 'fa-undo', 'text-orange-500'],
                                ];
                                $sc = $statusColors[$order->status] ?? ['bg-gray-50', 'text-gray-600', 'border-gray-200', 'fa-circle', 'text-gray-400'];
                                @endphp
                                <span class="badge-status {{ $sc[0] }} {{ $sc[1] }} border {{ $sc[2] }}">
                                    <i class="fas {{ $sc[3] }} {{ $sc[4] }}"></i>
                                    @switch($order->status)
                                        @case('pending') قيد الانتظار @break
                                        @case('confirmed') مؤكد @break
                                        @case('processing') قيد المعالجة @break
                                        @case('shipped') تم الشحن @break
                                        @case('delivered') تم التسليم @break
                                        @case('cancelled') ملغي @break
                                        @case('returned') مرتجع @break
                                        @default {{ $order->status }}
                                    @endswitch
                                </span>
                            </td>
                            <td>
                                @php
                                $payColors = [
                                    'pending' => ['bg-amber-50', 'text-amber-700', 'border-amber-200'],
                                    'paid' => ['bg-emerald-50', 'text-emerald-700', 'border-emerald-200'],
                                    'failed' => ['bg-red-50', 'text-red-700', 'border-red-200'],
                                    'refunded' => ['bg-orange-50', 'text-orange-700', 'border-orange-200'],
                                ];
                                $pc = $payColors[$order->payment_status] ?? ['bg-gray-50', 'text-gray-600', 'border-gray-200'];
                                @endphp
                                <span class="badge-status {{ $pc[0] }} {{ $pc[1] }} border {{ $pc[2] }}">
                                    @switch($order->payment_status)
                                        @case('pending') معلق @break
                                        @case('paid') مدفوع @break
                                        @case('failed') فشل @break
                                        @case('refunded') مسترجع @break
                                        @default {{ $order->payment_status }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="text-gray-500 text-sm whitespace-nowrap">{{ $order->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('control-style.orders.show', $order) }}" class="action-btn action-btn-show">
                                        <i class="fas fa-eye"></i> عرض
                                    </a>
                                    <a href="{{ route('control-style.orders.edit', $order) }}" class="action-btn action-btn-edit">
                                        <i class="fas fa-pen"></i> تحديث
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-400">
                                <i class="fas fa-receipt text-3xl mb-3 block"></i>
                                <p>لا توجد طلبات بعد</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
        <div class="admin-card-body border-t border-gray-100">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
