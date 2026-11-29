@extends('layouts.base')

@section('main')
    <x-bf::form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="post"
        url="/register">
        <h1 class="text-center color-dark-blue">Регистрация</h1>
        <x-bf::text name="login" label="Логин" placeholder="Vasya Kobin" class="rounded-4" />
        <x-bf::text name="fio" label="ФИО" placeholder="Иванов Вася Кобин" class="rounded-4" />
        <x-bf::tel name="phone" label="Номер телефона" placeholder="+7 (123) 456-78-90" class="rounded-4" />
        <x-bf::email name="email" label="Почта" placeholder="Vasya_Kobin@mail.ru" class="rounded-4" />
        <x-bf::password name="password" label="Пароль" placeholder="Vasya_14#" class="rounded-4" />
        <x-bf::submit class="rounded-4 btn w-100 mt-3">Зарегестрироваться</x-bf::submit>
        <a class="d-block mt-3 text-center color-blue text-decoration-none" href="{{ url('/login') }}">Уже есть аккаунт?
            Войти.</a>
    </x-bf::form>
@endsection
