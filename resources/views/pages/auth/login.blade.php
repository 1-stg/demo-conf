@extends('layouts.base')

@section('main')
    <x-bf::form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="post"
        url="/login">
        <h1 class="text-center color-dark-blue border-bottom pb-3 mb-3">Вход</h1>
        @if (session('success'))
            <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger rounded-4 text-center">{{ session('error') }}</div>
        @endif
        <x-bf::text name="login" label="Логин" placeholder="Vasya Kobin" class="rounded-4" />
        <x-bf::password name="password" label="Пароль" placeholder="Vasya_14#" class="rounded-4" />
        <x-bf::submit class="rounded-4 btn w-100 mt-3">Войти</x-bf::submit>
        <a class="d-block mt-3 text-center color-blue text-decoration-none" href="{{ url('/register') }}">Нет аккаунта?
            Регистрация.</a>
    </x-bf::form>
@endsection
