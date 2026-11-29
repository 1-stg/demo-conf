@extends('layouts.base')

@section('main')
    <x-bf::form class="mx-auto mt-lg-5 p-3 rounded-4 col-12 col-md-8 col-lg-6 border shadow-sm background-none" method="post"
        url="/create-application">
        <h1 class="text-center color-dark-blue border-bottom pb-3 mb-3">Создание заявки</h1>
        @if (session('success'))
            <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
        @endif
        <x-bf::select name="room_id" label="Конференция" :choices="$rooms" :selected="$room_id" placeholder="Выберите конференцию"
            class="rounded-4" />
        <x-bf::select name="payment_id" label="Тип оплаты" :choices="$payments" placeholder="Выберите тип оплаты"
            class="rounded-4" />
        <x-bf::hidden name="user_id" :value="auth()->user()->id" />
        <x-bf::datetime-local name="conf_start" label="Дата начала" class="rounded-4" />
        <x-bf::submit class="rounded-4 btn w-100 mt-3">Создать заявку</x-bf::submit>
    </x-bf::form>
@endsection
