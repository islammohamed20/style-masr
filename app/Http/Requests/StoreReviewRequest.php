<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "product_id" => ["required", "exists:products,id"],
            "order_id" => ["nullable", "exists:orders,id"],
            "rating" => ["required", "integer", "min:1", "max:5"],
            "title" => ["nullable", "string", "max:255"],
            "comment" => ["required", "string", "min:10", "max:5000"],
            "images" => ["nullable", "array"],
            "images.*" => ["image", "max:2048"],
        ];
    }

    public function messages(): array
    {
        return [
            "rating.required" => "التقييم مطلوب",
            "comment.required" => "التعليق مطلوب",
            "comment.min" => "التعليق يجب أن يكون 10 أحرف على الأقل",
            "images.*.image" => "الملف يجب أن يكون صورة",
        ];
    }
}