<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('pages.auth.login');
    }

    public function showRegisterForm()
    {
        return view('pages.auth.register');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => "required|string",
            'password' => "required|string",
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Вы успешно вошли в аккаунт');
        }

        return redirect('/login')->with('error', "Неверный логин или пароль.");
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users,login',
            'fio' => 'required|string|min:6|regex:/^[а-яА-ЯёЁ\s]+$/u',
            'phone' => 'required|string|min:10|max:30|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6|max:255',
        ]);

        User::create($data);

        return redirect()->route('login')->with('success', 'Вы успешно зарегестрировались!');
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Вы успешно вышли из аккаунта');
    }
}
