<?php

namespace App\Http\Requests;

use App\Services\Payment\PaymentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            "email" => $this->user() ? ["exclude"] : ["required", "string", "email", "max:255"],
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
            "payment_method" => ["required", Rule::in(app(PaymentService::class)->availableMethods())],
            "customer_notes" => ["nullable", "string", "max:1000"],
            "save_address" => ["nullable", "boolean"],
        ];
    }

    public function messages(): array
    {
        return [
            "email.required" => __("messages.ui.co_email_invalid"),
            "email.email" => __("messages.ui.co_email_invalid"),
            "first_name.required" => __("messages.ui.co_required_first_name"),
            "last_name.required" => __("messages.ui.co_required_last_name"),
            "phone.required" => __("messages.ui.co_required_phone"),
            "governorate.required" => __("messages.ui.co_required_governorate"),
            "city.required" => __("messages.ui.co_required_city"),
            "area.required" => __("messages.ui.co_required_area"),
            "street_address.required" => __("messages.ui.co_required_street_address"),
            "payment_method.*" => __("messages.ui.pay_unavailable"),
        ];
    }
}