<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "site_name_ar" => ["nullable", "string", "max:255"],
            "site_name_en" => ["nullable", "string", "max:255"],
            "site_tagline_ar" => ["nullable", "string", "max:255"],
            "site_tagline_en" => ["nullable", "string", "max:255"],
            "site_logo" => ["nullable", "image", "max:2048"],
            "clear_site_logo" => ["nullable", "boolean"],
            "favicon" => ["nullable", "image", "max:1024"],
            "desktop_logo_height" => ["nullable", "integer", "min:20", "max:200"],
            "facebook_url" => ["nullable", "url", "max:255"],
            "instagram_url" => ["nullable", "url", "max:255"],
            "tiktok_url" => ["nullable", "url", "max:255"],
            "whatsapp_number" => ["nullable", "string", "max:20"],
            "phone" => ["nullable", "string", "max:20"],
            "phone_additional" => ["nullable", "string", "max:20"],
            "email" => ["nullable", "email", "max:255"],
            "free_shipping_threshold" => ["nullable", "numeric", "min:0"],
            "cairo_shipping_cost" => ["nullable", "numeric", "min:0"],
            "other_governorates_shipping_cost" => ["nullable", "numeric", "min:0"],
            "meta_title_ar" => ["nullable", "string", "max:255"],
            "meta_title_en" => ["nullable", "string", "max:255"],
            "meta_description_ar" => ["nullable", "string"],
            "meta_description_en" => ["nullable", "string"],
            "slider_interval" => ["nullable", "integer", "min:1000", "max:30000"],
            "slider_desktop_interval" => ["nullable", "integer", "min:1000", "max:30000"],
            "slider_effect" => ["nullable", "string", "in:fade,slide"],
            "slider_transition_duration" => ["nullable", "integer", "min:100", "max:5000"],
            "guest_checkout_enabled" => ["nullable", "boolean"],
            "payment_cod_enabled" => ["nullable", "boolean"],
            "payment_whatsapp_enabled" => ["nullable", "boolean"],
            "payment_stripe_enabled" => ["nullable", "boolean"],
            "payment_local_enabled" => ["nullable", "boolean"],
            "payment_local_commission" => ["sometimes", "nullable", "numeric", "min:0", "max:100"],
            "payment_instapay_enabled" => ["nullable", "boolean"],
            "payment_instapay_phone" => ["sometimes", "nullable", "string", "max:20"],
        ];
    }

    public function messages(): array
    {
        return [
            "site_logo.image" => "الملف يجب أن يكون صورة",
            "favicon.image" => "الملف يجب أن يكون صورة",
            "facebook_url.url" => "رابط فيسبوك غير صحيح",
            "instagram_url.url" => "رابط انستغرام غير صحيح",
            "slider_interval.integer" => "مدة الشريحة يجب أن تكون رقماً صحيحاً",
            "slider_desktop_interval.integer" => "مدة شريحة سطح المكتب يجب أن تكون رقماً صحيحاً",
            "slider_effect.in" => "تأثير الانتقال يجب أن يكون fade أو slide",
            "slider_transition_duration.integer" => "مدة الانتقال يجب أن تكون رقماً صحيحاً",
        ];
    }
}