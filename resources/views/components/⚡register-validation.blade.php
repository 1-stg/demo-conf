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


<form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="POST"
    action="{{ url('/register') }}">
    @csrf

    <h1 class="text-center color-dark-blue">Регистрация</h1>

    {{-- Логин --}}
    <div class="mb-3">
        <label for="login" class="form-label">Логин</label>
        <input type="text" name="login" id="login" placeholder="Vasya123" value="{{ old('login', $login) }}"
            class="form-control rounded-4 @error('login') is-invalid @enderror" wire:model.live.blur="login">
        @error('login')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- ФИО --}}
    <div class="mb-3">
        <label for="fio" class="form-label">ФИО</label>
        <input type="text" name="fio" id="fio" placeholder="Иванов Вася Кобин"
            value="{{ old('fio', $fio) }}" class="form-control rounded-4 @error('fio') is-invalid @enderror"
            wire:model.live.blur="fio">
        @error('fio')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Телефон --}}
    <div class="mb-3">
        <label for="phone" class="form-label">Номер телефона</label>
        <input type="tel" name="phone" id="phone" placeholder="+7 (123) 456-78-90"
            value="{{ old('phone', $phone) }}" class="form-control rounded-4 @error('phone') is-invalid @enderror"
            wire:model.live.blur="phone">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Электронная почта --}}
    <div class="mb-3">
        <label for="email" class="form-label">Почта</label>
        <input type="email" name="email" id="email" placeholder="Vasya_Kobin@mail.ru"
            value="{{ old('email', $email) }}" class="form-control rounded-4 @error('email') is-invalid @enderror"
            wire:model.live.blur="email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Пароль --}}
    <div class="mb-3">
        <label for="password" class="form-label">Пароль</label>
        <input type="password" name="password" id="password" placeholder="Vasya_14#"
            class="form-control rounded-4 @error('password') is-invalid @enderror" wire:model.live.blur="password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="rounded-4 btn w-100 mt-3">
        Зарегистрироваться
    </button>

    <a class="d-block mt-3 text-center color-blue text-decoration-none" href="{{ url('/login') }}">
        Уже есть аккаунт? Войти.
    </a>
</form>
