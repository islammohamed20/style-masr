<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الاسم التعريفي *</label>
            <input type="text" name="name" value="{{ old('name', $template->name ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required placeholder="مثل: welcome_email, order_confirmation">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الموضوع (عربي) *</label>
            <input type="text" name="subject_ar" value="{{ old('subject_ar', $template->subject_ar ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">الموضوع (English)</label>
            <input type="text" name="subject_en" value="{{ old('subject_en', $template->subject_en ?? '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">المتغيرات (مفصولة بفاصلة)</label>
            <input type="text" name="placeholders" value="{{ old('placeholders', $template->placeholders ? implode(',', $template->placeholders) : '') }}" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" placeholder="مثل: {{name}}, {{email}}, {{order_id}}">
        </div>
    </div>

    <div>
        <label class="flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active ?? true)) class="rounded border-gray-400 text-amber-600">
            فعال
        </label>
    </div>

    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">محتوى الإيميل (عربي) *</label>
        <textarea name="body_ar" rows="10" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white" required>{{ old('body_ar', $template->body_ar ?? '') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">يمكنك استخدام المتغيرات مثل: {{name}}، {{email}}</p>
    </div>

    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">محتوى الإيميل (English)</label>
        <textarea name="body_en" rows="10" class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white">{{ old('body_en', $template->body_en ?? '') }}</textarea>
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="btn-primary btn-primary-solid">
        <i class="fas fa-save"></i> حفظ
    </button>
    <a href="{{ route('control-style.email-templates.index') }}" class="btn-outline">إلغاء</a>
</div>
