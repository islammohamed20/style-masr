<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الاسم (عربي) *</label>
            <input type="text" name="name_ar" value="{{ old('name_ar', $attribute->name_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الاسم (English)</label>
            <input type="text" name="name_en" value="{{ old('name_en', $attribute->name_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الرابط (Slug)</label>
            <input type="text" name="slug" value="{{ old('slug', $attribute->slug ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">النوع *</label>
            <select name="type" x-model="type" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
                <option value="select" @selected(old('type', $attribute->type ?? 'select') === 'select')>قائمة منسدلة</option>
                <option value="radio" @selected(old('type', $attribute->type ?? '') === 'radio')>اختيار واحد</option>
                <option value="color" @selected(old('type', $attribute->type ?? '') === 'color')>لون</option>
                <option value="button" @selected(old('type', $attribute->type ?? '') === 'button')>زر</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الترتيب</label>
            <input type="number" name="order" value="{{ old('order', $attribute->order ?? 0) }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
        </div>
    </div>

    <div class="flex items-center gap-4">
        <label class="flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_filterable" value="1" @checked(old('is_filterable', $attribute->is_filterable ?? true)) class="rounded border-gray-400 text-amber-600">
            قابل للفلترة
        </label>
        <label class="flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $attribute->is_visible ?? true)) class="rounded border-gray-400 text-amber-600">
            ظاهر
        </label>
    </div>

    {{-- Values with drag-and-drop sorting --}}
    <div>
        <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-bold text-gray-700">قيم الخاصية <span class="text-xs text-gray-400 font-normal">(اسحب وأفلت لترتيب)</span></label>
            <button type="button" @click="addValue" class="text-sm text-amber-600 hover:text-amber-800 font-semibold">
                <i class="fas fa-plus"></i> إضافة قيمة
            </button>
        </div>

        <div id="sortable-values" class="space-y-2">
            <template x-for="(value, index) in values" :key="index">
                <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl draggable-value hover:bg-gray-100 transition" :data-index="index">
                    <span class="text-gray-400 cursor-grab active:cursor-grabbing sort-handle">
                        <i class="fas fa-grip-vertical"></i>
                    </span>
                    <input type="hidden" :name="'values['+index+'][id]'" x-model="value.id">
                    <div class="flex-1">
                        <input type="text" :name="'values['+index+'][value_ar]'" x-model="value.value_ar"
                               placeholder="القيمة بالعربية" class="w-full rounded-lg border-gray-300 bg-white text-sm" required>
                    </div>
                    <div class="flex-1">
                        <input type="text" :name="'values['+index+'][value_en]'" x-model="value.value_en"
                               placeholder="English value" class="w-full rounded-lg border-gray-300 bg-white text-sm">
                    </div>
                    <div class="w-20" x-show="type === 'color'">
                        <input type="color" :name="'values['+index+'][color_code]'" x-model="value.color_code"
                               class="w-10 h-10 rounded-lg border border-gray-300 cursor-pointer">
                    </div>
                    <button type="button" @click="removeValue(index)" class="text-red-500 hover:text-red-700 p-1">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </template>
        </div>

        <p x-show="values.length === 0" class="text-sm text-gray-400 mt-2">
            لم تضف أي قيم بعد. أضف القيم مثل المقاسات (S, M, L) أو الألوان.
        </p>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.attributes.index') }}" class="btn-outline">إلغاء</a>
</div>
