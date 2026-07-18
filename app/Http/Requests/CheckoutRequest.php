<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "first_name" => ["required", "string", "max:255"],
            "last_name" => ["required", "string", "max:255"],
            "phone" => ["required", "string", "max:20"],
            "governorate" => ["required", "string", "max:255"],
            "city" => ["required", "string", "max:255"],
            "area" => ["required", "string", "max:255"],
            "street_address" => ["required", "string", "max:255"],
            "building_number" => ["nullable", "string", "max:50"],
            "floor_number" => ["nullable", "string", "max:50"],
            "apartment_number" => ["nullable", "string", "max:50"],
            "landmark" => ["nullable", "string", "max:255"],
            "payment_method" => ["required", Rule::in(["cod", "paymob", "fawry", "card"])],
            "customer_notes" => ["nullable", "string", "max:1000"],
            "save_address" => ["nullable", "boolean"],
        ];
    }

    public function messages(): array
    {
        return [
            "first_name.required" => "الاسم الأول مطلوب",
            "last_name.required" => "اسم العائلة مطلوب",
            "phone.required" => "رقم الهاتف مطلوب",
            "governorate.required" => "المحافظة مطلوبة",
            "city.required" => "المدينة مطلوبة",
            "area.required" => "المنطقة مطلوبة",
            "street_address.required" => "العنوان بالتفصيل مطلوب",
            "payment_method.required" => "يرجى اختيار طريقة الدفع",
        ];
    }
}