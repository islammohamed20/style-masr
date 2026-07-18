<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttributeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('attributes', 'slug')],
            'type' => ['required', Rule::in(['select', 'radio', 'color', 'button'])],
            'is_filterable' => ['nullable', 'boolean'],
            'is_visible' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
            'values' => ['nullable', 'array'],
            'values.*.value_ar' => ['required_with:values', 'string', 'max:255'],
            'values.*.value_en' => ['nullable', 'string', 'max:255'],
            'values.*.color_code' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'name_ar.required' => 'اسم الخاصية بالعربية مطلوب',
            'type.required' => 'نوع الخاصية مطلوب',
            'type.in' => 'نوع الخاصية غير صالح',
            'slug.unique' => 'الرابط مستخدم بالفعل',
            'values.*.value_ar.required_with' => 'قيمة الخاصية بالعربية مطلوبة',
        ];
    }
}
