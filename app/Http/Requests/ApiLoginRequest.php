<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['email' => ['required', 'email'], 'password' => ['required', 'string']];
    }

    public function messages(): array
    {
        return ['email.required' => 'L’adresse e-mail est obligatoire.', 'email.email' => 'L’adresse e-mail est invalide.', 'password.required' => 'Le mot de passe est obligatoire.'];
    }
}
