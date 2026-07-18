@csrf
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">المنتج *</label>
        <select name="product_id" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
            <option value="">-- اختر منتج --</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id', $flashSale->product_id ?? '') == $product->id)>
                    {{ $product->name_ar }} ({{ $product->name_en ?? '' }}) - {{ number_format($product->price, 0) }} ج.م
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">سعر العرض *</label>
        <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price', $flashSale->sale_price ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">الحد الأقصى للكمية</label>
        <input type="number" min="0" name="quantity_limit" value="{{ old('quantity_limit', $flashSale->quantity_limit ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" placeholder="اترك فارغاً بدون حد">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">بداية العرض</label>
        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($flashSale->starts_at) ? $flashSale->starts_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">نهاية العرض</label>
        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', isset($flashSale->ends_at) ? $flashSale->ends_at->format('Y-m-d\TH:i') : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
    </div>
</div>

<div class="mt-5 p-4 bg-gray-50 rounded-xl">
    <label class="block text-sm font-bold text-gray-700 mb-3">خيارات إضافية</label>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <label class="flex items-center gap-2 text-sm cursor-pointer p-2 rounded-lg hover:bg-white transition">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flashSale->is_active ?? true)) class="rounded border-gray-400 text-gray-900">
            نشط
        </label>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.flash_sales.index') }}" class="btn-outline">إلغاء</a>
</div>
