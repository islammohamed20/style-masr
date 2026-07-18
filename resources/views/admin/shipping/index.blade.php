@extends('layouts.admin')

@section('title', 'طرق الشحن')

@section('content')

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm font-semibold flex items-center gap-2">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

<div class="admin-card mb-6">
    <div class="admin-card-header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">أسعار الشحن</h3>
                <p class="text-sm text-gray-500">تحديث تكاليف الشحن والشحن المجاني</p>
            </div>
        </div>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.shipping.update-prices') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5" for="cairo_shipping_cost">تكلفة شحن القاهرة والجيزة والقليوبية</label>
                    <input type="number" step="0.01" id="cairo_shipping_cost" name="cairo_shipping_cost" value="{{ $settings['cairo_shipping_cost'] }}"
                           class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-amber-500 focus:ring-amber-500/20 text-right" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5" for="other_governorates_shipping_cost">تكلفة شحن باقي المحافظات</label>
                    <input type="number" step="0.01" id="other_governorates_shipping_cost" name="other_governorates_shipping_cost" value="{{ $settings['other_governorates_shipping_cost'] }}"
                           class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-amber-500 focus:ring-amber-500/20 text-right" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5" for="free_shipping_threshold">حد الشحن المجاني</label>
                    <input type="number" step="0.01" id="free_shipping_threshold" name="free_shipping_threshold" value="{{ $settings['free_shipping_threshold'] }}"
                           class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-amber-500 focus:ring-amber-500/20 text-right">
                    <p class="text-xs text-gray-500 mt-1">اتركه فارغًا إذا لا يوجد شحن مجاني</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="btn-primary btn-primary-gold">
                    <i class="fas fa-save"></i> حفظ أسعار الشحن
                </button>
            </div>
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-truck"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">طرق الشحن</h3>
                <p class="text-sm text-gray-500">إدارة طرق وأسعار الشحن المتاحة</p>
            </div>
        </div>
        <a href="{{ route('control-style.shipping.create') }}" class="btn-primary btn-primary-gold">
            <i class="fas fa-plus"></i> إضافة طريقة شحن
        </a>
    </div>
    <div class="admin-card-body p-0">
        @if($shippingMethods->isEmpty())
        <div class="text-center py-12 text-gray-500">
            <i class="fas fa-truck text-4xl mb-3 opacity-50"></i>
            <p>لا توجد طرق شحن مضافة بعد</p>
            <a href="{{ route('control-style.shipping.create') }}" class="text-amber-600 hover:text-amber-700 font-semibold inline-block mt-2">
                إضافة أول طريقة شحن
            </a>
        </div>
        @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>التكلفة الأساسية</th>
                    <th>الشحن المجاني</th>
                    <th>أيام التوصيل</th>
                    <th>المحافظات</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shippingMethods as $index => $method)
                <tr>
                    <td class="text-gray-500">{{ $index + 1 }}</td>
                    <td>
                        <div class="font-semibold">{{ $method->name_ar }}</div>
                        <div class="text-xs text-gray-500">{{ $method->name_en }}</div>
                    </td>
                    <td>{{ number_format($method->base_cost, 2) }} ج.م</td>
                    <td>
                        @if($method->free_shipping_threshold)
                            <span class="text-green-600 font-semibold">أقل من {{ number_format($method->free_shipping_threshold, 0) }} ج.م</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td>{{ $method->estimated_delivery_days ?? '-' }}</td>
                    <td>
                        @if($method->governorates)
                            <span class="text-xs text-gray-500">{{ count($method->governorates) }} محافظة</span>
                        @else
                            <span class="text-xs text-gray-400">جميع المحافظات</span>
                        @endif
                    </td>
                    <td>
                        @if($method->is_active)
                            <span class="badge-status bg-green-50 text-green-700 border border-green-200">
                                <i class="fas fa-circle text-green-500"></i> نشط
                            </span>
                        @else
                            <span class="badge-status bg-gray-50 text-gray-500 border border-gray-200">
                                <i class="fas fa-circle text-gray-400"></i> غير نشط
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('control-style.shipping.edit', $method) }}" class="action-btn action-btn-edit">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <form method="POST" action="{{ route('control-style.shipping.destroy', $method) }}" class="inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn action-btn-delete">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection

