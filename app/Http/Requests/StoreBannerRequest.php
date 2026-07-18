<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod("PUT") || $this->isMethod("PATCH");

        return [
            "title_ar" => ["required", "string", "max:255"],
            "title_en" => ["nullable", "string", "max:255"],
            "description_ar" => ["nullable", "string"],
            "description_en" => ["nullable", "string"],
            "image_desktop" => [$isUpdate ? "nullable" : "required", "image", "max:4096"],
            "image_mobile" => ["nullable", "image", "max:4096"],
            "link_url" => ["nullable", "url", "max:255"],
            "link_text_ar" => ["nullable", "string", "max:255"],
            "link_text_en" => ["nullable", "string", "max:255"],
            "type" => ["required", Rule::in(["hero", "promotional", "category", "brand"])],
            "position" => ["required", Rule::in(["home_hero", "home_secondary", "category_top", "sidebar"])],
            "order" => ["nullable", "integer", "min:0"],
            "is_active" => ["nullable", "boolean"],
            "starts_at" => ["nullable", "date"],
            "expires_at" => ["nullable", "date", "after_or_equal:starts_at"],
        ];
    }

    public function messages(): array
    {
        return [
            "title_ar.required" => "عنوان البنر بالعربية مطلوب",
            "image_desktop.required" => "صورة البنر مطلوبة",
            "image_desktop.image" => "الملف يجب أن يكون صورة",
            "image_desktop.max" => "حجم الصورة يجب أن لا يتجاوز 4 ميجابايت",
            "link_url.url" => "الرابط يجب أن يكون رابطًا صحيحًا",
        ];
    }
}
