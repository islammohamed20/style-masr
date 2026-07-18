<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            "slug" => ["nullable", "string", "max:255", Rule::unique("products", "slug")],
            "sku" => ["required", "string", "max:255", Rule::unique("products", "sku")],
            "description_ar" => ["nullable", "string"],
            "description_en" => ["nullable", "string"],
            "short_description_ar" => ["nullable", "string"],
            "short_description_en" => ["nullable", "string"],
            "category_id" => ["required", "exists:categories,id"],
            "brand_id" => ["nullable", "exists:brands,id"],
            "price" => ["required", "numeric", "min:0"],
            "sale_price" => ["nullable", "numeric", "min:0", "lte:price"],
            "cost" => ["nullable", "numeric", "min:0"],
            "stock_quantity" => ["required", "integer", "min:0"],
            "manage_stock" => ["nullable", "boolean"],
            "stock_status" => ["required", Rule::in(["in_stock", "out_of_stock", "pre_order"])],
            "low_stock_threshold" => ["nullable", "integer", "min:0"],
            "material_ar" => ["nullable", "string", "max:255"],
            "material_en" => ["nullable", "string", "max:255"],
            "care_instructions_ar" => ["nullable", "string"],
            "care_instructions_en" => ["nullable", "string"],
            "size_guide" => ["nullable", "string"],
            "is_featured" => ["nullable", "boolean"],
            "is_new" => ["nullable", "boolean"],
            "new_expires_at" => ["nullable", "date"],
            "is_bestseller" => ["nullable", "boolean"],
            "is_active" => ["nullable", "boolean"],
            "status" => ["required", Rule::in(["draft", "published"])],
            "meta_title_ar" => ["nullable", "string", "max:255"],
            "meta_title_en" => ["nullable", "string", "max:255"],
            "meta_description_ar" => ["nullable", "string"],
            "meta_description_en" => ["nullable", "string"],
            "images" => ["nullable", "array"],
            "images.*" => ["image", "max:4096"],
            "attributes" => ["nullable", "array"],
            "attributes.*" => ["nullable", "array"],
            "attributes.*.*" => ["integer", "exists:attribute_values,id"],
        ];
    }

    public function messages(): array
    {
        return [
            "name_ar.required" => "اسم المنتج بالعربية مطلوب",
            "sku.required" => "كود المنتج (SKU) مطلوب",
            "sku.unique" => "كود المنتج مستخدم بالفعل",
            "category_id.required" => "يرجى اختيار التصنيف",
            "price.required" => "سعر المنتج مطلوب",
            "price.numeric" => "السعر يجب أن يكون رقمًا",
            "sale_price.lte" => "سعر الخصم يجب أن يكون أقل من أو يساوي السعر الأصلي",
            "status.required" => "حالة النشر مطلوبة",
            "images.*.image" => "الملف المرفوع يجب أن يكون صورة",
            "images.*.max" => "حجم الصورة يجب أن لا يتجاوز 4 ميجابايت",
        ];
    }
}
