<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'text' => 'required|string|max:2500',
            'file' => 'nullable|file|max:5000|mimes:png,jpg,jpeg,webp,gif',
        ];
    }

    public function attributes()
    {
        return [
            'email' => 'почта',
            'text' => 'текст',
            'file' => 'файл',
        ];
    }
}
