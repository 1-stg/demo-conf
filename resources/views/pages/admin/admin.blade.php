@extends('layouts.base')

@section('main')
    @if (session('success'))
        <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
    @endif

    <div class="p-3 background-dark-blue rounded-4 mb-3">
        <form method="GET">
            <div class="row g-3 background-dark-blue rounded-3">
                <div class="col-12 col-lg-4">
                    <input type="text" name="search" class="form-control rounded-4" id="search"
                        placeholder="Поиск по названию" value="{{ request('search') }}">
                </div>

                <div class="col-12 col-lg-4">
                    <select class="form-select rounded-4" name="status_id">
                        <option value="">Все статусы</option>
                        @foreach ($statuses as $id => $status)
                            <option value="{{ $id }}" @selected(request('status_id') == $id)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-4">
                    <select class="form-select rounded-4" name="room_id">
                        <option value="">Все залы</option>
                        @foreach ($rooms as $id => $room)
                            <option value="{{ $id }}" @selected(request('room_id') == $id)>{{ $room }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-6">
                    <select class="form-select rounded-4" name="payment_id">
                        <option value="">Типы оплаты</option>
                        @foreach ($payments as $id => $payment)
                            <option value="{{ $id }}" @selected(request('payment_id') == $id)>{{ $payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-lg-6">
                    <select class="form-select rounded-4" name="sort">
                        <option value="">Дата начала</option>
                        <option value="date_desc" @selected(request('sort') == 'date_desc')>Сначала старые</option>
                        <option value="date_asc" @selected(request('sort') == 'date_asc')>Сначала новые</option>
                    </select>
                </div>

                <div class="col-12 col-lg-6">
                    <button type="submit" class="btn rounded-4 w-100">Найти</button>
                </div>

                <div class="col-12 col-lg-6">
                    <a href="{{ url()->current() }}" class="btn rounded-4 w-100">Сбросить</a>
                </div>
            </div>
        </form>
    </div>


    @if ($applications->isEmpty())
        <div class="alert alert-info rounded-4 text-center">У вас пока нет заявок.</div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
            @foreach ($applications as $application)
                <div class="col">
                    <div class="card w-100 h-100 shadow-sm">
                        @if ($application->room)
                            <img src="{{ asset("web/photos/conf/conf-{$application->room->id}.{$application->room->photo}") }}"
                                class="card-img-top" alt="Фото конференции" loading="lazy">
                        @endif

                        <div class="card-body d-flex flex-column gap-2 justify-content-between">
                            <h5 class="card-title fw-bold border-bottom pb-3">
                                {{ $application->room?->name ?? 'Зал не указан' }}
                            </h5>

                            <h5 class="card-text">
                                Дата начала:
                                <span class="fw-bold">{{ $application->conf_start?->format('d.m.Y в H:i') }}</span>
                            </h5>

                            <h5 class="card-text">
                                Тип оплаты:
                                <span class="fw-bold">{{ $application->payment?->name ?? 'Не указан' }}</span>
                            </h5>

                            <h5 class="card-text">
                                Пользователь:
                                <span class="fw-bold">{{ $application->user?->login ?? 'Не указан' }}</span>
                            </h5>

                            <h5 class="card-text">
                                <x-bf::form url="/switch-status" method="post">
                                    <x-bf::select name="status_id" label="Статус заявки" :choices="$statuses"
                                        placeholder="Выберите статус" :selected="$application->status_id" class="rounded-4" />
                                    <x-bf::hidden name="application_id" :value="$application->id"></x-bf::hidden>
                                    <x-bf::submit class="rounded-4 btn w-100">Изменить статус</x-bf::submit>
                                </x-bf::form>
                            </h5>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    {{ $applications->links() }}
@endsection
