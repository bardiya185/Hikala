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
            'product_id' => 'required|exists:products,id',
            'body' => 'required|string|min:10|max:2000',
            'rating' => 'required|integer|min:1|max:5',
            'advantages' => 'nullable|array|max:10',
            'advantages.*' => 'string|max:255',
            'disadvantages' => 'nullable|array|max:10',
            'disadvantages.*' => 'string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'متن نظر الزامی است.',
            'body.min' => 'متن نظر باید حداقل ۱۰ کاراکتر باشد.',
            'body.max' => 'متن نظر نباید بیشتر از ۲۰۰۰ کاراکتر باشد.',

            'rating.required' => 'امتیازدهی الزامی است.',
            'rating.integer' => 'امتیاز باید عدد معتبر باشد.',
            'rating.min' => 'امتیاز باید بین ۱ تا ۵ باشد.',
            'rating.max' => 'امتیاز باید بین ۱ تا ۵ باشد.',

            'advantages.array' => 'نقاط قوت باید آرایه باشند.',
            'advantages.max' => 'حداکثر ۱۰ نقطه قوت می‌توانید اضافه کنید.',
            'advantages.*.string' => 'هر نقطه قوت باید متن معتبر باشد.',
            'advantages.*.max' => 'هر نقطه قوت نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'disadvantages.array' => 'نقاط ضعف باید آرایه باشند.',
            'disadvantages.max' => 'حداکثر ۱۰ نقطه ضعف می‌توانید اضافه کنید.',
            'disadvantages.*.string' => 'هر نقطه ضعف باید متن معتبر باشد.',
            'disadvantages.*.max' => 'هر نقطه ضعف نباید بیشتر از ۲۵۵ کاراکتر باشد.',
        ];
    }
}