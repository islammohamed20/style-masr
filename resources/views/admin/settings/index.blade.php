@extends('layouts.admin')

@section('title', 'إعدادات الموقع')

@section('content')
<div>
    <form method="POST" action="{{ route('control-style.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm font-semibold flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        <div class="space-y-6">
            @foreach($groups as $groupKey => $group)
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-amber-50 flex items-center justify-center text-amber-600">
                            <i class="fas {{ $group['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">{{ $group['title'] }}</h3>
                        </div>
                    </div>
                </div>
                <div class="admin-card-body">
                    @if($group['custom_template'] ?? false)
                    {{-- Custom template for payments --}}
                    <div class="space-y-1 max-w-sm mr-0 ml-auto">
                        @foreach($group['options'] as $option)
                        @php $checked = ($settings[$option['key']] ?? '0') === '1'; @endphp
                        <div>
                            <div class="flex items-center gap-3 py-2.5 border-b border-gray-100">
                                <label for="{{ $option['key'] }}" class="flex-1 text-sm font-medium text-gray-800 cursor-pointer select-none text-right">
                                    {{ $option['label'] }}
                                </label>
                                <input type="hidden" name="{{ $option['key'] }}" value="0">
                                <input type="checkbox" id="{{ $option['key'] }}" name="{{ $option['key'] }}" value="1"
                                       {{ $checked ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-amber-500 focus:ring-amber-500/20 cursor-pointer flex-shrink-0">
                            </div>
                            @if(isset($option['sub']))
                            @php
                                $subKey = $option['sub']['key'];
                                $subVal = $settings[$subKey] ?? '';
                            @endphp
                            <div class="pb-3 pt-1.5 px-1 border-b border-gray-100">
                                <label class="block text-xs font-semibold text-gray-500 mb-1.5 text-right">{{ $option['sub']['label'] }}</label>
                                <input type="{{ $option['sub']['type'] }}"
                                       name="{{ $subKey }}"
                                       id="{{ $subKey }}"
                                       value="{{ $subVal }}"
                                       placeholder="{{ $option['sub']['placeholder'] ?? '' }}"
                                       dir="ltr"
                                       class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm focus:bg-white focus:border-amber-500 focus:ring-amber-500/20 text-right">
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach($group['fields'] as $fieldKey => $field)
                        @php
                            $value = old($fieldKey, $settings[$fieldKey] ?? '');
                            $colSpan = ($field['type'] ?? 'text') === 'textarea' ? 'md:col-span-2' : '';
                        @endphp
                        <div class="{{ $colSpan }}">
                            <label class="block text-sm font-bold text-gray-700 mb-1.5" for="{{ $fieldKey }}">
                                {{ $field['label'] }}
                            </label>
                            @if(($field['type'] ?? 'text') === 'file')
                            <div class="space-y-2">
                                @if($value && in_array(pathinfo($value, PATHINFO_EXTENSION), ['jpg','jpeg','png','webp','svg','ico']))
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $value) }}"
                                         alt="{{ $field['label'] }}"
                                         class="max-w-[200px] max-h-[120px] rounded-lg border border-gray-200 {{ $fieldKey === 'favicon' ? 'p-1 bg-gray-50' : '' }}">
                                </div>
                                @endif
                                <input type="file" id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                       accept="{{ $field['accept'] ?? 'image/*' }}"
                                       class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition cursor-pointer">
                                @if($value && ($field['clearable'] ?? false))
                                <label class="inline-flex items-center gap-2 text-xs text-gray-500">
                                    <input type="checkbox" name="clear_{{ $fieldKey }}" value="1">
                                    <span>حذف الملف الحالي</span>
                                </label>
                                @endif
                            </div>
                            @elseif(($field['type'] ?? 'text') === 'select')
                            <select id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                    class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                                @foreach($field['options'] as $optValue => $optLabel)
                                <option value="{{ $optValue }}" {{ (string)$value === (string)$optValue ? 'selected' : '' }}>{{ $optLabel }}</option>
                                @endforeach
                            </select>
                            @elseif(($field['type'] ?? 'text') === 'textarea')
                            <textarea id="{{ $fieldKey }}" name="{{ $fieldKey }}" rows="3"
                                      class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">{{ $value }}</textarea>
                            @elseif(($field['type'] ?? 'text') === 'checkbox')
                            <div class="flex items-center gap-3 pt-1">
                                <input type="hidden" name="{{ $fieldKey }}" value="0">
                                <input type="checkbox" id="{{ $fieldKey }}" name="{{ $fieldKey }}" value="1"
                                       {{ $value ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-amber-600 focus:ring-amber-500/20 cursor-pointer">
                                <span class="text-sm text-gray-600">{{ $field['description'] ?? '' }}</span>
                            </div>
                            @elseif(($field['type'] ?? 'text') === 'number')
                            <input type="number" id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                   value="{{ $value }}"
                                   step="{{ $field['step'] ?? 'any' }}"
                                   class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                            @elseif(($field['type'] ?? 'text') === 'email')
                            <input type="email" id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                   value="{{ $value }}" dir="ltr"
                                   class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                            @elseif(($field['type'] ?? 'text') === 'url')
                            <input type="url" id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                   value="{{ $value }}" dir="ltr"
                                   class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                            @else
                            <input type="text" id="{{ $fieldKey }}" name="{{ $fieldKey }}"
                                   value="{{ $value }}"
                                   class="w-full rounded-xl border-gray-300 bg-gray-50 focus:bg-white focus:border-amber-500 focus:ring-amber-500/20">
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="btn-primary btn-primary-gold">
                <i class="fas fa-save"></i> حفظ جميع الإعدادات
            </button>
            <a href="{{ route('control-style.maintenance.index') }}" class="btn-secondary">
                <i class="fas fa-tools"></i> أدوات الصيانة
            </a>
        </div>
    </form>
</div>

@endsection