@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم العربي *</label>
        <input type="text" name="name_ar" value="{{ old('name_ar', $product->name_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الاسم الإنجليزي</label>
        <input type="text" name="name_en" value="{{ old('name_en', $product->name_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الرابط (Slug)</label>
        <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">SKU *</label>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">التصنيف *</label>
        <select name="category_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
            <option value="">اختر التصنيف</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->name_ar }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الماركة</label>
        <select name="brand_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            <option value="">بدون</option>
            @foreach($brands as $brand)
            <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id ?? '') === (string) $brand->id)>{{ $brand->name_ar }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">السعر *</label>
        <div class="relative">
            <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">ج.م</span>
        </div>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">سعر التخفيض</label>
        <div class="relative">
            <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">ج.م</span>
        </div>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الكمية *</label>
        <input type="number" min="0" name="stock_quantity"
               value="{{ old('stock_quantity', isset($product) ? (($product->variants?->count() ?? 0) ? $product->variants->sum('stock_quantity') : ($product->stock_quantity ?? 0)) : ($product->stock_quantity ?? 0)) }}"
               class="w-full rounded-xl border-gray-300 bg-gray-100 focus:bg-gray-100"
               @if(isset($product) && $product->variants?->count()) readonly @endif required>
        @if(isset($product) && $product->variants?->count())
        <p class="text-xs text-gray-500 mt-1">يتم حساب كمية المنتج تلقائيًا من مجموع كميات المتغيرات.</p>
        @endif
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">حالة المخزون</label>
        <select name="stock_status" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            <option value="in_stock" @selected(old('stock_status', $product->stock_status ?? 'in_stock') === 'in_stock')>متوفر</option>
            <option value="out_of_stock" @selected(old('stock_status', $product->stock_status ?? '') === 'out_of_stock')>غير متوفر</option>
            <option value="pre_order" @selected(old('stock_status', $product->stock_status ?? '') === 'pre_order')>طلب مسبق</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الحالة</label>
        <select name="status" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
            <option value="draft" @selected(old('status', $product->status ?? 'draft') === 'draft')>مسودة</option>
            <option value="published" @selected(old('status', $product->status ?? '') === 'published')>منشور</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الوسوم (مفصولة بفاصلة)</label>
        <input type="text" name="tags" value="{{ old('tags', isset($product) && is_array($product->tags) ? implode(',', $product->tags) : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف قصير عربي</label>
        <textarea name="short_description_ar" rows="3" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('short_description_ar', $product->short_description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف قصير إنجليزي</label>
        <textarea name="short_description_en" rows="3" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('short_description_en', $product->short_description_en ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف عربي</label>
        <textarea name="description_ar" rows="5" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_ar', $product->description_ar ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">وصف إنجليزي</label>
        <textarea name="description_en" rows="5" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('description_en', $product->description_en ?? '') }}</textarea>
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition" title="عند التفعيل يتم تتبع المخزون وإظهار تنبيهات النقص.">
            <input type="checkbox" name="manage_stock" value="1" @checked(old('manage_stock', $product->manage_stock ?? true)) class="rounded border-gray-400 text-gray-900">
            إدارة المخزون
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition" title="المنتج النشط فقط يظهر للعملاء في المتجر.">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشط
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition" title="يظهر المنتج في أقسام المنتجات المميزة.">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) class="rounded border-gray-400 text-gray-900">
            مميز
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition" title="يظهر المنتج ضمن قسم جديد حتى تاريخ الانتهاء (إن وُجد).">
            <input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new ?? false)) class="rounded border-gray-400 text-gray-900">
            جديد
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition" title="يظهر المنتج في أقسام الأعلى مبيعًا.">
            <input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $product->is_bestseller ?? false)) class="rounded border-gray-400 text-gray-900">
            الأكثر مبيعًا
        </label>
    </div>
    <div class="mt-3 max-w-sm">
        <label class="block text-sm font-bold text-gray-700 mb-1">تاريخ انتهاء حالة "جديد"</label>
        <input type="date" name="new_expires_at"
               value="{{ old('new_expires_at', isset($product) && $product->new_expires_at ? \Illuminate\Support\Carbon::parse($product->new_expires_at)->format('Y-m-d') : '') }}"
               class="w-full rounded-xl border-gray-300 bg-white focus:bg-white">
        <p class="text-xs text-gray-500 mt-1">بعد هذا التاريخ لن يظهر المنتج في قسم "جديد" تلقائيًا.</p>
    </div>
</div>



<div class="mt-6 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">صور المنتج</label>
    <input type="file" name="images[]" multiple accept="image/*"
           class="w-full rounded-xl border-gray-300 bg-white focus:bg-white file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-900 file:text-white hover:file:bg-gray-800">

    @if(isset($product) && $product->images->count())
    <div class="mt-3 grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
        @foreach($product->images as $image)
        <div class="relative group">
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->alt_text_ar ?? '' }}"
                 class="w-full h-24 object-cover rounded-lg border border-gray-200">
            <label class="absolute top-1 right-1 w-6 h-6 bg-white/90 rounded-full flex items-center justify-center cursor-pointer hover:bg-red-50 transition">
                <input type="checkbox" name="delete_images[]" value="{{ $image->id }}"
                       class="w-3.5 h-3.5 text-red-600 rounded border-gray-300">
            </label>
            @if($image->is_primary)
            <span class="absolute bottom-1 left-1 text-[10px] bg-amber-500 text-white px-2 py-1 rounded">أساسي</span>
            @else
            <label class="absolute bottom-1 left-1 text-[10px] bg-white/90 text-gray-700 px-2 py-1 rounded cursor-pointer hover:bg-amber-50 transition border border-gray-200">
                <input type="radio" name="primary_image" value="{{ $image->id }}" class="sr-only">تعيين رئيسي
            </label>
            @endif
        </div>
        @endforeach
    </div>
    <p class="text-xs text-gray-400 mt-2">حدد الصور لحذفها. أول صورة يتم رفعها تصبح الأساسية.</p>
    @else
    <p class="text-xs text-gray-400 mt-2">أول صورة ترفعها تصبح الصورة الأساسية للمنتج.</p>
    @endif
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.products.index') }}" class="btn-outline">إلغاء</a>
</div>
