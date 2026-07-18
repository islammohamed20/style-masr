<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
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
            "slug" => ["nullable", "string", "max:255", Rule::unique("categories", "slug")->ignore($this->route('category'))],
            "description_ar" => ["nullable", "string"],
            "description_en" => ["nullable", "string"],
            "parent_id" => ["nullable", "exists:categories,id"],
            "image" => ["nullable", "image", "max:2048"],
            "icon" => ["nullable", "string", "max:255"],
            "order" => ["nullable", "integer", "min:0"],
            "is_active" => ["nullable", "boolean"],
            "is_featured" => ["nullable", "boolean"],
            "meta_title_ar" => ["nullable", "string", "max:255"],
            "meta_title_en" => ["nullable", "string", "max:255"],
            "meta_description_ar" => ["nullable", "string"],
            "meta_description_en" => ["nullable", "string"],
            "shein_fetch_method" => ["nullable", "in:none,api"],
            "shein_url" => ["nullable", "url", "max:1000"],
            "shein_category_id" => ["nullable", "string", "max:100"],
            "shein_fetch_limit" => ["nullable", "integer", "in:50,100,200"],
            "shein_category_url" => ["nullable", "url", "max:1000"],
            "shein_max_products" => ["nullable", "integer", "min:1", "max:100"],
            "shein_default_stock" => ["nullable", "integer", "min:0"],
            "show_in_homepage" => ["nullable", "boolean"],
            "homepage_section" => ["nullable", "in:new_arrivals,trending,both"],
            "homepage_product_count" => ["nullable", "integer", "min:1", "max:50"],
            "traffic_auto_import" => ["nullable", "boolean"],
            "traffic_keywords" => ["nullable", "string", "max:1000"],
            "traffic_max_products" => ["nullable", "integer", "min:1", "max:500"],
            "traffic_default_stock" => ["nullable", "integer", "min:0"],
        ];
    }

    public function messages(): array
    {
        return [
            "name_ar.required" => "╪د╪│┘à ╪د┘╪ز╪╡┘┘è┘ ╪ذ╪د┘╪╣╪▒╪ذ┘è╪ر ┘à╪╖┘┘ê╪ذ",
            "parent_id.exists" => "╪د┘╪ز╪╡┘┘è┘ ╪د┘╪ث╪ذ ╪║┘è╪▒ ┘à┘ê╪ش┘ê╪»",
            "image.image" => "╪د┘┘à┘┘ ┘è╪ش╪ذ ╪ث┘ ┘è┘â┘ê┘ ╪╡┘ê╪▒╪ر",
        ];
    }
}
