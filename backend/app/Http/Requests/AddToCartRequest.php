<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'product_variant_id.required' => 'تنوع محصول الزامی است',
            'product_variant_id.exists' => 'تنوع محصول یافت نشد',
            'quantity.min' => 'تعداد باید حداقل ۱ باشد',
            'quantity.max' => 'حداکثر ۱۰۰ قلم مجاز است',
        ];
    }
}