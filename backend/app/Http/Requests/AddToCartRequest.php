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
            'product_variant_id.required' => 'انتخاب نوع محصول الزامی است',
            'product_variant_id.exists' => 'نوع محصول پیدا نشد',
            'quantity.min' => 'تعداد باید حداقل ۱ باشد',
            'quantity.max' => 'حداکثر ۱۰۰ عدد مجاز است',
        ];
    }
}