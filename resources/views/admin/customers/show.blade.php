@extends('layouts.admin')

@section('title', 'تفاصيل العميل')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="text-lg font-bold">{{ $customer->name }}</h3>
            <p class="text-sm text-gray-500">{{ $customer->email }}</p>
        </div>
        <a href="{{ route('control-style.customers.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="p-4 bg-amber-50 rounded-xl text-center">
                <p class="text-2xl font-bold text-amber-700">{{ number_format($totalSpent, 0) }} ج.م</p>
                <p class="text-sm text-amber-600">إجمالي المشتريات</p>
            </div>
            <div class="p-4 bg-blue-50 rounded-xl text-center">
                <p class="text-2xl font-bold text-blue-700">{{ $orderCount }}</p>
                <p class="text-sm text-blue-600">عدد الطلبات</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl text-center">
                <p class="text-gray-700 font-medium">{{ $customer->created_at->format('Y-m-d') }}</p>
                <p class="text-sm text-gray-500">تاريخ التسجيل</p>
            </div>
        </div>

        <h4 class="font-bold text-gray-900 mb-3">آخر الطلبات</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">رقم الطلب</th>
                        <th class="px-4 py-3">المجموع</th>
                        <th class="px-4 py-3">الحالة</th>
                        <th class="px-4 py-3">طريقة الدفع</th>
                        <th class="px-4 py-3">التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->orders as $order)
                    <tr class="bg-white border-b">
                        <td class="px-4 py-3 font-medium">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ number_format($order->total, 0) }} ج.م</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $order->status === 'delivered' ? 'green' : ($order->status === 'cancelled' ? 'red' : 'yellow') }}-100 text-{{ $order->status === 'delivered' ? 'green' : ($order->status === 'cancelled' ? 'red' : 'yellow') }}-800">
                                {{ __('messages.order.status_' . $order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $order->payment_method }}</td>
                        <td class="px-4 py-3">{{ $order->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-gray-500">لا توجد طلبات</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
