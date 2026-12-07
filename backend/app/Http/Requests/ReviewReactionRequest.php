<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewReactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:like,dislike',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'نوع واکنش الزامی است.',
            'type.in' => 'نوع واکنش باید لایک یا دیسلایک باشد.',
        ];
    }
}