@extends('layouts.admin')

@section('title', 'تعديل طريقة الشحن')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                <i class="fas fa-truck"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">تعديل طريقة الشحن: {{ $shipping->name_ar }}</h3>
            </div>
        </div>
        <a href="{{ route('control-style.shipping.index') }}" class="btn-outline">
            <i class="fas fa-arrow-right"></i> العودة
        </a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('control-style.shipping.update', $shipping) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">الاسم (عربي) *</label>
                    <input type="text" name="name_ar" value="{{ old('name_ar', $shipping->name_ar) }}" required
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">الاسم (إنجليزي) *</label>
                    <input type="text" name="name_en" value="{{ old('name_en', $shipping->name_en) }}" required dir="ltr"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">الوصف (عربي)</label>
                    <textarea name="description_ar" rows="2"
                              class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">{{ old('description_ar', $shipping->description_ar) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">الوصف (إنجليزي)</label>
                    <textarea name="description_en" rows="2" dir="ltr"
                              class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">{{ old('description_en', $shipping->description_en) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">التكلفة الأساسية (جنيه) *</label>
                    <input type="number" name="base_cost" value="{{ old('base_cost', $shipping->base_cost) }}" required min="0" step="0.01"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">الشحن المجاني للطلبات فوق (جنيه)</label>
                    <input type="number" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $shipping->free_shipping_threshold) }}" min="0" step="0.01"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">أيام التوصيل المتوقعة</label>
                    <input type="text" name="estimated_delivery_days" value="{{ old('estimated_delivery_days', $shipping->estimated_delivery_days) }}"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">ترتيب الظهور</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $shipping->sort_order) }}" min="0"
                           class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">المحافظات المتاحة</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200 max-h-60 overflow-y-auto">
                        @foreach($governorates as $gov)
                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-amber-700">
                            <input type="checkbox" name="governorates[]" value="{{ $gov }}"
                                   class="rounded border-gray-300 text-amber-600 focus:ring-amber-500/20"
                                   {{ in_array($gov, old('governorates', $shipping->governorates ?? [])) ? 'checked' : '' }}>
                            {{ $gov }}
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-1">اترك كل الخيارات فارغة لتفعيل الشحن لجميع المحافظات</p>
                </div>
                <div>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $shipping->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-amber-600 focus:ring-amber-500/20">
                        <span class="text-sm font-bold text-gray-700">نشط</span>
                    </label>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="btn-primary btn-primary-gold">
                    <i class="fas fa-save"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

