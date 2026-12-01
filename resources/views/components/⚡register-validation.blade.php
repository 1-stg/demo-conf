<?php

use Livewire\Component;
use Livewire\Attributes\Validate;

new class extends Component {
    #[Validate('required|string|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users,login')]
    public string $login = '';

    #[Validate('required|string|min:6|regex:/^[а-яА-ЯёЁ\s]+$/u')]
    public string $fio = '';

    #[Validate('required|string|min:10|max:30|regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/')]
    public string $phone = '';

    #[Validate('required|email|max:255')]
    public string $email = '';

    #[Validate('required|string|min:6|max:255')]
    public string $password = '';
};
?>

<x-bf::form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="post"
    url="/register">
    <h1 class="text-center color-dark-blue">Регистрация</h1>

    {{-- Логин --}}
    <x-bf::text name="login" label="Логин" placeholder="Vasya123"  :class="$errors->has('login') ? 'is-invalid rounded-4' : 'rounded-4'" disable-errors
        wire:model.live.blur="login" />
    @error('login')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    {{-- ФИО --}}
    <x-bf::text name="fio" label="ФИО" placeholder="Иванов Вася Кобин"  :class="$errors->has('fio') ? 'is-invalid rounded-4' : 'rounded-4'" disable-errors
        wire:model.live.blur="fio" />
    @error('fio')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    {{-- Телефон --}}
    <x-bf::tel name="phone" label="Номер телефона" placeholder="+7 (123) 456-78-90"  :class="$errors->has('phone') ? 'is-invalid rounded-4' : 'rounded-4'" disable-errors
        wire:model.live.blur="phone" />
    @error('phone')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    {{-- Электронная почта --}}
    <x-bf::email name="email" label="Почта" placeholder="Vasya_Kobin@mail.ru"  :class="$errors->has('email') ? 'is-invalid rounded-4' : 'rounded-4'" disable-errors
        wire:model.live.blur="email" />
    @error('email')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    {{-- Пароль --}}
    <x-bf::password name="password" label="Пароль" placeholder="Vasya_14#"  :class="$errors->has('password') ? 'is-invalid rounded-4' : 'rounded-4'" disable-errors
        wire:model.live.blur="password" />
    @error('password')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror

    <x-bf::submit class="rounded-4 btn w-100 mt-3">
        Зарегистрироваться
    </x-bf::submit>

    <a class="d-block mt-3 text-center color-blue text-decoration-none" href="{{ url('/login') }}">
        Уже есть аккаунт? Войти.
    </a>
</x-bf::form>
