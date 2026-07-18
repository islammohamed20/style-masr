<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartAddRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "product_id" => ["required", "exists:products,id"],
            "variant_id" => ["nullable", "exists:product_variants,id"],
            "quantity" => ["required", "integer", "min:1", "max:99"],
            "selected_color" => ["nullable", "string", "max:100"],
            "selected_size" => ["nullable", "string", "max:50"],
        ];
    }

    public function messages(): array
    {
        return [
            "product_id.required" => "المنتج مطلوب",
            "product_id.exists" => "المنتج غير موجود",
            "quantity.required" => "الكمية مطلوبة",
            "quantity.min" => "الكمية يجب أن تكون 1 على الأقل",
        ];
    }
}