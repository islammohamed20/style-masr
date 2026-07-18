@extends('layouts.admin')

@section('title', 'تعديل قالب واتساب')

@section('content')
<div class="admin-card max-w-3xl mx-auto">
    <div class="admin-card-header">
        <h3 class="text-lg font-bold">تعديل: {{ $template->name }}</h3>
        <a href="{{ route('control-style.whatsapp.templates.index') }}" class="btn-secondary text-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>
    <div class="admin-card-body">
        @if($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
        @endif

        <form action="{{ route('control-style.whatsapp.templates.update', $template) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">اسم القالب *</label>
                    <input type="text" name="name" value="{{ old('name', $template->name) }}" class="w-full p-2 border rounded-lg" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">المعرّف (Slug) *</label>
                    <input type="text" name="slug" value="{{ old('slug', $template->slug) }}" class="w-full p-2 border rounded-lg font-mono" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">الحدث (Trigger Event)</label>
                <select name="trigger_event" class="w-full p-2 border rounded-lg">
                    <option value="">— يدوي فقط —</option>
                    @foreach($events as $value => $label)
                    <option value="{{ $value }}" {{ old('trigger_event', $template->trigger_event) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">اختر الحدث الذي سيُرسل القالب تلقائياً عند حدوثه</p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">محتوى الرسالة *</label>
                <textarea name="content" rows="6" class="w-full p-2 border rounded-lg font-mono text-sm" required>{{ old('content', $template->content) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">
                    استخدم المتغيرات التالية: <code class="bg-gray-100 px-1 rounded">{{ '{order_number}' }}</code>
                    <code class="bg-gray-100 px-1 rounded">{{ '{customer_name}' }}</code>
                    <code class="bg-gray-100 px-1 rounded">{{ '{total}' }}</code>
                    <code class="bg-gray-100 px-1 rounded">{{ '{tracking_number}' }}</code>
                </p>
            </div>

            <div class="flex gap-6 mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="auto_send" value="1" {{ old('auto_send', $template->auto_send) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm font-medium">إرسال تلقائي عند الحدث</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }} class="w-4 h-4">
                    <span class="text-sm font-medium">نشط</span>
                </label>
            </div>

            <button type="submit" class="btn-primary btn-primary-solid">
                <i class="fas fa-save"></i> حفظ التغييرات
            </button>
        </form>
    </div>
</div>
@endsection
