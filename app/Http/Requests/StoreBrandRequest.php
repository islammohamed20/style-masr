<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name_ar" => ["required", "string", "max:255"],
            "name_en" => ["nullable", "string", "max:255"],
            "slug" => ["nullable", "string", "max:255", Rule::unique("brands", "slug")->ignore($this->route('brand'))],
            "description_ar" => ["nullable", "string"],
            "description_en" => ["nullable", "string"],
            "logo" => ["nullable", "image", "max:2048"],
            "banner" => ["nullable", "image", "max:4096"],
            "website" => ["nullable", "url", "max:255"],
            "order" => ["nullable", "integer", "min:0"],
            "is_active" => ["nullable", "boolean"],
            "is_featured" => ["nullable", "boolean"],
            "is_local" => ["nullable", "boolean"],
            "meta_title_ar" => ["nullable", "string", "max:255"],
            "meta_title_en" => ["nullable", "string", "max:255"],
            "meta_description_ar" => ["nullable", "string"],
            "meta_description_en" => ["nullable", "string"],
        ];
    }

    public function messages(): array
    {
        return [
            "name_ar.required" => "اسم الماركة بالعربية مطلوب",
            "logo.image" => "الملف يجب أن يكون صورة",
        ];
    }
}
