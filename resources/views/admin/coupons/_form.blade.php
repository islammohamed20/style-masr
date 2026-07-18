@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">كود الكوبون *</label>
        <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم العربي *</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $coupon->name_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">النوع *</label>
        <select name="type" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
            <option value="percentage" @selected(old('type', $coupon->type ?? 'percentage') === 'percentage')>نسبة</option>
            <option value="fixed" @selected(old('type', $coupon->type ?? '') === 'fixed')>قيمة ثابتة</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">القيمة *</label>
        <input type="number" step="0.01" min="0" name="value" value="{{ old('value', $coupon->value ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الحد الأدنى للطلب</label>
        <input type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">أقصى خصم</label>
        <input type="number" step="0.01" min="0" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">حد الاستخدام الكلي</label>
        <input type="number" min="0" name="usage_limit" value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">حد الاستخدام لكل مستخدم</label>
        <input type="number" min="0" name="usage_per_user" value="{{ old('usage_per_user', $coupon->usage_per_user ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">بداية التفعيل</label>
        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($coupon->starts_at) ? $coupon->starts_at?->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">نهاية التفعيل</label>
        <input type="datetime-local" name="expires_at" value="{{ old('expires_at', isset($coupon->expires_at) ? $coupon->expires_at?->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">IDs التصنيفات (مفصولة بفاصلة)</label>
        <input type="text" name="applicable_categories" value="{{ old('applicable_categories', isset($coupon) && is_array($coupon->applicable_categories) ? implode(',', $coupon->applicable_categories) : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">IDs المنتجات (مفصولة بفاصلة)</label>
        <input type="text" name="applicable_products" value="{{ old('applicable_products', isset($coupon) && is_array($coupon->applicable_products) ? implode(',', $coupon->applicable_products) : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشط
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.coupons.index') }}" class="btn-outline">إلغاء</a>
</div>