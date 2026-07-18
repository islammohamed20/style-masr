@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم العربي *</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $brand->name_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم الإنجليزي</label>
        <input type="text" name="name_en" value="{{ old('name_en', $brand->name_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $brand->slug ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">رابط الموقع</label>
        <input type="url" name="website" value="{{ old('website', $brand->website ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">لوجو الماركة</label>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
        @if(isset($brand) && $brand->logo)
        <div class="mt-2 flex items-center gap-3">
            <img src="{{ asset('storage/' . $brand->logo) }}" class="max-w-[80px] max-h-[40px] rounded-lg border border-gray-200">
            <label class="inline-flex items-center gap-1.5 text-xs text-gray-500 cursor-pointer hover:text-red-500">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-gray-300">
                إزالة اللوجو
            </label>
        </div>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">صورة البانر (للماركات المحلية)</label>
        <input type="file" name="banner" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
        @if(isset($brand) && $brand->banner)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $brand->banner) }}" class="max-w-[200px] rounded-lg border border-gray-200">
        </div>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الترتيب</label>
        <input type="number" min="0" name="order" value="{{ old('order', $brand->order ?? 0) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف عربي</label>
        <textarea name="description_ar" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_ar', $brand->description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف إنجليزي</label>
        <textarea name="description_en" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_en', $brand->description_en ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $brand->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشطة
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $brand->is_featured ?? false)) class="rounded border-gray-400 text-gray-900">
            مميزة
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_local" value="1" @checked(old('is_local', $brand->is_local ?? false)) class="rounded border-gray-400 text-gray-900">
            ماركة محلية (تظهر في الصفحة الرئيسية)
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.brands.index') }}" class="btn-outline">إلغاء</a>
</div>