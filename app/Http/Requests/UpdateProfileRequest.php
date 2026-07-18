<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "string", "email", "max:255", Rule::unique("users", "email")->ignore($this->user()->id)],
            "phone" => ["nullable", "string", "max:20"],
            "avatar" => ["nullable", "image", "max:2048"],
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "الاسم مطلوب",
            "email.required" => "البريد الإلكتروني مطلوب",
            "email.email" => "البريد الإلكتروني غير صحيح",
            "email.unique" => "البريد الإلكتروني مستخدم بالفعل",
        ];
    }
}