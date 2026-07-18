@extends('layouts.admin')

@section('title', 'المدفوعات')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="admin-card">
        <div class="admin-card-body text-center">
            <p class="text-3xl font-bold text-green-700">{{ number_format($totalRevenue, 0) }} ج.م</p>
            <p class="text-sm text-gray-500">إجمالي الإيرادات</p>
        </div>
    </div>
    <div class="admin-card">
        <div class="admin-card-body text-center">
            <p class="text-3xl font-bold text-yellow-700">{{ number_format($pendingAmount, 0) }} ج.م</p>
            <p class="text-sm text-gray-500">المبالغ المعلقة</p>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">المدفوعات</h3>
        <span class="text-sm text-gray-500">إجمالي {{ $payments->total() }} معاملة</span>
    </div>
    <div class="admin-card-body">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-right">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">رقم الطلب</th>
                        <th class="px-4 py-3">العميل</th>
                        <th class="px-4 py-3">المبلغ</th>
                        <th class="px-4 py-3">طريقة الدفع</th>
                        <th class="px-4 py-3">حالة الدفع</th>
                        <th class="px-4 py-3">التاريخ</th>
                        <th class="px-4 py-3">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $payment->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $payment->order_number }}</td>
                        <td class="px-4 py-3">{{ $payment->user->name ?? 'زائر' }}</td>
                        <td class="px-4 py-3">{{ number_format($payment->total, 0) }} ج.م</td>
                        <td class="px-4 py-3">
                            @switch($payment->payment_method)
                                @case('cod') <span class="text-xs bg-gray-100 px-2 py-1 rounded">الدفع عند الاستلام</span> @break
                                @case('paymob') <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Paymob</span> @break
                                @case('fawry') <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Fawry</span> @break
                                @case('card') <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded">بطاقة</span> @break
                                @default <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $payment->payment_method }}</span>
                            @endswitch
                        </td>
                        <td class="px-4 py-3">
                            @switch($payment->payment_status)
                                @case('paid') <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">مدفوع</span> @break
                                @case('pending') <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">معلق</span> @break
                                @case('failed') <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">فشل</span> @break
                                @case('refunded') <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">مسترجع</span> @break
                                @default <span class="px-2 py-1 text-xs rounded-full bg-gray-100">{{ $payment->payment_status }}</span>
                            @endswitch
                        </td>
                        <td class="px-4 py-3">{{ $payment->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('control-style.payments.show', $payment) }}" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center py-8 text-gray-500">لا توجد مدفوعات</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</div>
@endsection
