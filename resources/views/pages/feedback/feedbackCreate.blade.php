@extends('layouts.base')

@section('main')
    <x-bf::form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="post"
        url="/feedback-create" files>
        <h1 class="text-center color-dark-blue border-bottom pb-3 mb-3">Обратная связь</h1>
        @if (session('success'))
            <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
        @endif
        <x-bf::email name="email" label="Почта" placeholder="Vasya_Kobin@mail.ru" class="rounded-4" />
        <x-bf::textarea name="text" label="Текст сообщения" placeholder="Напишите ваше мнение тут..." class="rounded-4" />
        <x-bf::file name="file" label="Файл" class="rounded-4" />
        <x-bf::submit class="rounded-4 btn w-100 mt-3">Оставить сообщение</x-bf::submit>
    </x-bf::form>
@endsection
