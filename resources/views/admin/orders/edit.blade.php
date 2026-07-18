@extends('layouts.admin')

@section('title', 'تحديث حالة الطلب')

@section('content')
<div class="max-w-2xl">
    <div class="admin-card">
        <div class="admin-card-body">
            <p class="text-sm text-gray-500 mb-4">
                طلب رقم <strong class="text-gray-900">#{{ $order->order_number }}</strong>
                &mdash;
                <span class="text-gray-400">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</span>
            </p>

            <form method="POST" action="{{ route('control-style.orders.update', $order) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">حالة الطلب</label>
                    <select name="status" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
                        @foreach(['pending'=>'قيد الانتظار','confirmed'=>'مؤكد','processing'=>'قيد المعالجة','shipped'=>'تم الشحن','delivered'=>'تم التسليم','cancelled'=>'ملغي','returned'=>'مرتجع'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('status', $order->status) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">حالة الدفع</label>
                    <select name="payment_status" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
                        @foreach(['pending'=>'معلق','paid'=>'مدفوع','failed'=>'فشل','refunded'=>'مسترجع'] as $val => $label)
                        <option value="{{ $val }}" @selected(old('payment_status', $order->payment_status) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">ملاحظات الإدارة</label>
                    <textarea name="admin_notes" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('admin_notes', $order->admin_notes) }}</textarea>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary btn-primary-solid">
                        <i class="fas fa-save"></i> حفظ التحديث
                    </button>
                    <a href="{{ route('control-style.orders.show', $order) }}" class="btn-outline">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
