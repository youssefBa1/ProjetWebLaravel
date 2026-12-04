<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_banned === false;
    }

    public function rules(): array
    {
        return [
            'media_id' => [$this->isMethod('POST') ? 'required' : 'sometimes', 'integer', 'exists:media,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
