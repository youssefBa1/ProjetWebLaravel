<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-products') === true;
    }

    public function rules(): array
    {
        return [
            'media_id' => ['nullable', 'integer', 'exists:media,id'],
            'external_selection' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            'format' => ['required', 'in:vinyl,bluray'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'media_id' => 'média',
            'external_selection' => 'média externe',
            'name' => 'nom',
            'format' => 'format',
            'price' => 'prix',
            'stock' => 'stock',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if (! $this->filled('media_id') && ! $this->filled('external_selection')) {
                $validator->errors()->add('media_id', 'Sélectionnez un média local ou un résultat externe.');
            }
        });
    }
}
