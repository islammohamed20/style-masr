@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">العنوان العربي *</label>
        <input type="text" name="title_ar" value="{{ old('title_ar', $banner->title_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">العنوان الإنجليزي</label>
        <input type="text" name="title_en" value="{{ old('title_en', $banner->title_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">صورة الديسكتوب {{ isset($banner) && !$banner->image_desktop ? '*' : '' }}</label>
        <input type="file" name="image_desktop" accept="image/*" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800" {{ isset($banner) && $banner->image_desktop ? '' : 'required' }}>
        @if(isset($banner) && $banner->image_desktop)
        <div class="mt-2 flex items-center gap-3">
            <img src="{{ asset('storage/' . $banner->image_desktop) }}" alt="Current desktop image" class="h-16 w-auto rounded border border-gray-200 object-contain bg-gray-50">
            <span class="text-xs text-gray-500">{{ $banner->image_desktop }}</span>
        </div>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">صورة الموبايل</label>
        <input type="file" name="image_mobile" accept="image/*" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
        @if(isset($banner) && $banner->image_mobile)
        <div class="mt-2 flex items-center gap-3">
            <img src="{{ asset('storage/' . $banner->image_mobile) }}" alt="Current mobile image" class="h-16 w-auto rounded border border-gray-200 object-contain bg-gray-50">
            <span class="text-xs text-gray-500">{{ $banner->image_mobile }}</span>
        </div>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الرابط</label>
        <input type="url" name="link_url" value="{{ old('link_url', $banner->link_url ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">نص الزر العربي</label>
        <input type="text" name="link_text_ar" value="{{ old('link_text_ar', $banner->link_text_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">النوع</label>
        <select name="type" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            @foreach(['hero','promotional','category','brand'] as $type)
                <option value="{{ $type }}" @selected(old('type', $banner->type ?? 'hero') === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الموضع</label>
        <select name="position" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            @foreach(['home_hero','home_secondary','category_top','sidebar'] as $position)
                <option value="{{ $position }}" @selected(old('position', $banner->position ?? 'home_hero') === $position)>{{ $position }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الترتيب</label>
        <input type="number" min="0" name="order" value="{{ old('order', $banner->order ?? 0) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">بداية التفعيل</label>
        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($banner->starts_at) ? $banner->starts_at?->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">نهاية التفعيل</label>
        <input type="datetime-local" name="expires_at" value="{{ old('expires_at', isset($banner->expires_at) ? $banner->expires_at?->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $banner->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشط
        </label>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف عربي</label>
        <textarea name="description_ar" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_ar', $banner->description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف إنجليزي</label>
        <textarea name="description_en" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_en', $banner->description_en ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.banners.index') }}" class="btn-outline">إلغاء</a>
</div>
