@extends('layouts.admin')

@section('title', 'تفاصيل الدفع')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div>
            <h3 class="text-lg font-bold">طلب #{{ $payment->order_number }}</h3>
            <p class="text-sm text-gray-500">{{ $payment->created_at->format('Y-m-d H:i') }}</p>
        </div>
        <a href="{{ route('control-style.payments.index') }}" class="btn-outline text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-sm text-gray-500">العميل</p>
                <p class="font-bold">{{ $payment->user->name ?? 'زائر' }}</p>
                <p class="text-sm text-gray-500">{{ $payment->user->email ?? '' }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-sm text-gray-500">المبلغ</p>
                <p class="font-bold text-lg">{{ number_format($payment->total, 0) }} ج.م</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-sm text-gray-500">طريقة الدفع</p>
                <p class="font-bold">{{ $payment->payment_method }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-sm text-gray-500">حالة الدفع</p>
                <p class="font-bold">
                    @switch($payment->payment_status)
                        @case('paid') <span class="text-green-600">مدفوع</span> @break
                        @case('pending') <span class="text-yellow-600">معلق</span> @break
                        @case('failed') <span class="text-red-600">فشل</span> @break
                        @case('refunded') <span class="text-orange-600">مسترجع</span> @break
                    @endswitch
                </p>
            </div>
        </div>

        <h4 class="font-bold text-gray-900 mb-3">المنتجات</h4>
        <table class="w-full text-sm text-right mb-4">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-4 py-3">المنتج</th>
                    <th class="px-4 py-3">الكمية</th>
                    <th class="px-4 py-3">السعر</th>
                    <th class="px-4 py-3">المجموع</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->items as $item)
                <tr class="bg-white border-b">
                    <td class="px-4 py-3">{{ $item->product->name_ar ?? 'منتج' }}</td>
                    <td class="px-4 py-3">{{ $item->quantity }}</td>
                    <td class="px-4 py-3">{{ number_format($item->price, 0) }} ج.م</td>
                    <td class="px-4 py-3">{{ number_format($item->total, 0) }} ج.م</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
