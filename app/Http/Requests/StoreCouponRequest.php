<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $couponId = $this->route("coupon")?->id;

        return [
            "code" => ["required", "string", "max:50", Rule::unique("coupons", "code")->ignore($couponId)],
            "name_ar" => ["required", "string", "max:255"],
            "name_en" => ["nullable", "string", "max:255"],
            "description_ar" => ["nullable", "string"],
            "description_en" => ["nullable", "string"],
            "type" => ["required", Rule::in(["percentage", "fixed"])],
            "value" => ["required", "numeric", "min:0"],
            "min_order_amount" => ["nullable", "numeric", "min:0"],
            "max_discount_amount" => ["nullable", "numeric", "min:0"],
            "usage_limit" => ["nullable", "integer", "min:0"],
            "usage_per_user" => ["nullable", "integer", "min:1"],
            "is_active" => ["nullable", "boolean"],
            "starts_at" => ["nullable", "date"],
            "expires_at" => ["nullable", "date", "after_or_equal:starts_at"],
            "applicable_categories" => ["nullable", "array"],
            "applicable_products" => ["nullable", "array"],
        ];
    }

    public function messages(): array
    {
        return [
            "code.required" => "كود الخصم مطلوب",
            "code.unique" => "كود الخصم مستخدم بالفعل",
            "name_ar.required" => "اسم الكوبون بالعربية مطلوب",
            "type.required" => "نوع الخصم مطلوب",
            "value.required" => "قيمة الخصم مطلوبة",
        ];
    }
}
