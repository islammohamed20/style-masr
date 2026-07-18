{{-- Category Form --}}
@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم العربي *</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $category->name_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم الإنجليزي</label>
        <input type="text" name="name_en" value="{{ old('name_en', $category->name_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">التصنيف الأب</label>
        <select name="parent_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            <option value="">بدون</option>
            @foreach($parentCategories as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $parent->id)>{{ $parent->name_ar }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">ترتيب العرض</label>
        <input type="number" min="0" name="order" value="{{ old('order', $category->order ?? 0) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">صورة التصنيف</label>
        <input type="file" name="image" accept="image/*" class="w-full rounded-xl border-gray-300 bg-white focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">
        @if(isset($category) && $category->image)
            <div class="mt-2 flex items-center gap-2">
                <img src="{{ asset('storage/' . $category->image) }}" class="w-16 h-16 object-cover rounded-lg border">
                <span class="text-xs text-gray-400">الصورة الحالية</span>
            </div>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف عربي</label>
        <textarea name="description_ar" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_ar', $category->description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف إنجليزي</label>
        <textarea name="description_en" rows="4" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_en', $category->description_en ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشط
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured ?? false)) class="rounded border-gray-400 text-gray-900">
            مميز
        </label>
    </div>
</div>

<div class="mt-5 p-4 bg-green-50 rounded-xl border border-green-200">
    <label class="block text-sm font-bold text-gray-700 mb-3">
        <i class="fas fa-wifi text-green-600"></i> إعدادات Traffic — الاستيراد التلقائي
    </label>

    <div class="mb-4">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="traffic_auto_import" value="1"
                   @checked(old('traffic_auto_import', $category->traffic_auto_import ?? false))
                   class="rounded border-gray-300 text-green-600 focus:ring-green-500">
            <span class="text-sm font-medium text-gray-700">تفعيل الاستيراد التلقائي من Traffic</span>
        </label>
        <p class="text-xs text-gray-400 mt-1">عند تفعيله، سيتم اقتراح المنتجات المطابقة من Traffic لهذا التصنيف تلقائياً</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">كلمات مفتاحية للمطابقة</label>
        <textarea name="traffic_keywords" rows="3"
                  class="w-full rounded-xl border-gray-300 bg-white focus:bg-white"
                  placeholder="bag, handbag, backpack, purse, clutch, شنطة, حقيبة">{{ old('traffic_keywords', $category->traffic_keywords ?? '') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">
            اكتب الكلمات المفتاحية مفصولة بفواصل (,) — سيتم مطابقتها مع اسم المنتج وتصنيفه في Traffic
        </p>
    </div>

    <div class="grid grid-cols-2 gap-4 mt-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">عدد المنتجات المراد جلبها</label>
            <input type="number" name="traffic_max_products" min="1" max="500"
                   value="{{ old('traffic_max_products', $category->traffic_max_products ?? 50) }}"
                   class="w-full rounded-xl border-gray-300 bg-white focus:bg-white">
            <p class="text-xs text-gray-400 mt-1">الحد الأقصى لعدد المنتجات المقترحة من Traffic</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">المخزون الافتراضي</label>
            <input type="number" name="traffic_default_stock" min="0"
                   value="{{ old('traffic_default_stock', $category->traffic_default_stock ?? 100) }}"
                   class="w-full rounded-xl border-gray-300 bg-white focus:bg-white">
            <p class="text-xs text-gray-400 mt-1">الكمية الافتراضية عند استيراد المنتج</p>
        </div>
    </div>
</div>

<div class="mt-5 p-4 bg-blue-50 rounded-xl border border-blue-200">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات العرض في الصفحة الرئيسية</label>

    <div class="mb-4">
        <label class="flex items-center gap-2">
            <input type="checkbox" name="show_in_homepage" value="1" 
                   @checked(old('show_in_homepage', $category->show_in_homepage ?? false))
                   class="rounded border-gray-300 text-pink-600 focus:ring-pink-500">
            <span class="text-sm font-medium text-gray-700">عرض في الصفحة الرئيسية</span>
        </label>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">القسم في الصفحة الرئيسية</label>
            <select name="homepage_section" class="w-full rounded-xl border-gray-300 bg-white focus:bg-white">
                <option value="new_arrivals" @selected(old('homepage_section', $category->homepage_section ?? 'new_arrivals') === 'new_arrivals')>وصل حديثاً</option>
                <option value="trending" @selected(old('homepage_section', $category->homepage_section ?? 'trending') === 'trending')>الأكثر مبيعاً (Trending)</option>
                <option value="both" @selected(old('homepage_section', $category->homepage_section ?? 'both') === 'both')>كلاهما</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">عدد المنتجات الظاهرة</label>
            <input type="number" name="homepage_product_count" min="1" max="50"
                   value="{{ old('homepage_product_count', $category->homepage_product_count ?? 8) }}"
                   class="w-full rounded-xl border-gray-300 bg-white focus:bg-white">
            <p class="text-xs text-gray-400 mt-1">يتم اختيار المنتجات عشوائياً عند كل فتح للصفحة</p>
        </div>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.categories.index') }}" class="btn-outline">إلغاء</a>
</div>