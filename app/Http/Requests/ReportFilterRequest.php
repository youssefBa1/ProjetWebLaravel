<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin.access') === true;
    }

    public function rules(): array
    {
        return ['status' => ['nullable', 'in:pending,resolved,dismissed']];
    }
}
