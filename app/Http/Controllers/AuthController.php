<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreUserRequest;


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

    public function register(StoreUserRequest $request)
    {
        $data = $request->validated();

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
