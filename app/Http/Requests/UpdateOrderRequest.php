<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "status" => ["required", Rule::in(["pending", "confirmed", "processing", "shipped", "delivered", "cancelled", "returned"])],
            "payment_status" => ["required", Rule::in(["pending", "paid", "failed", "refunded"])],
            "admin_notes" => ["nullable", "string"],
            "tracking_number" => ["nullable", "string", "max:255"],
            "shipping_carrier" => ["nullable", "string", "max:255"],
        ];
    }

    public function messages(): array
    {
        return [
            "status.required" => "حالة الطلب مطلوبة",
            "payment_status.required" => "حالة الدفع مطلوبة",
        ];
    }
}