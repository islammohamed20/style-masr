<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFlashSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "product_id" => ["required", "exists:products,id"],
            "price" => ["required", "numeric", "min:0"],
            "quantity" => ["required", "integer", "min:1"],
            "starts_at" => ["required", "date"],
            "ends_at" => ["required", "date", "after:starts_at"],
            "is_active" => ["nullable", "boolean"],
        ];
    }

    public function messages(): array
    {
        return [
            "product_id.required" => "المنتج مطلوب",
            "price.required" => "السعر مطلوب",
            "quantity.required" => "الكمية مطلوبة",
            "starts_at.required" => "تاريخ البداية مطلوب",
            "ends_at.required" => "تاريخ النهاية مطلوب",
            "ends_at.after" => "تاريخ النهاية يجب أن يكون بعد تاريخ البداية",
        ];
    }
}