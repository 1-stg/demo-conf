<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => 'required|string|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users,login',
            'fio' => 'required|string|min:6|regex:/^[а-яА-ЯёЁ\s]+$/u',
            'phone' => 'required|string|min:10|max:30|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255',
        ];
    }

    public function attributes()
    {
        return [
            'login' => 'логин',
            'fio' => 'фио',
            'phone' => 'номер телефона',
            'email' => 'почта',
            'password' => 'пароль',
        ];
    }
}
