@extends('layouts.base')

@section('main')
    @if (session('success'))
        <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
    @endif

    @if ($users->isEmpty())
        <div class="alert alert-info rounded-4 text-center">Ничего не найдено.</div>
    @else
        <h2 class="mb-3 ps-1">Активные пользователи:</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
            @foreach ($users as $user)
                <div class="col">
                    <div class="card w-100 h-100 shadow-sm">
                        <div class="card-body d-flex flex-column gap-2 justify-content-between">
                            <h5 class="card-title fw-bold border-bottom  pb-3">
                                Логин: <span class="fw-normal">{{ $user->login }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                ФИО: <span class="fw-normal">{{ $user->fio }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Телефон: <span class="fw-normal">{{ $user->phone }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Почта: <span class="fw-normal">{{ $user->email }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Роль: <span class="fw-normal">{{ $user->role->name }}</span>
                            </h5>
                            <form action=""></form>
                            <form action="{{ url("/admin/users/$user->id") }}" method="POST">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn rounded-4 w-100">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $users->links() }}

        <h2 class="mb-3 ps-1">Удалённые пользователи:</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
            @foreach ($deleted_users as $user)
                <div class="col">
                    <div class="card w-100 h-100 shadow-sm">
                        <div class="card-body d-flex flex-column gap-2 justify-content-between">
                            <h5 class="card-title fw-bold border-bottom  pb-3">
                                Логин: <span class="fw-normal">{{ $user->login }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                ФИО: <span class="fw-normal">{{ $user->fio }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Телефон: <span class="fw-normal">{{ $user->phone }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Почта: <span class="fw-normal">{{ $user->email }}</span>
                            </h5>

                            <h5 class="card-text fw-bold border-bottom pb-3">
                                Роль: <span class="fw-normal">{{ $user->role->name }}</span>
                            </h5>
                            <form action=""></form>
                            <form action="{{ url("/admin/users/$user->id") }}" method="POST">
                                @csrf
                                @method('patch')
                                <button type="submit" class="btn rounded-4 w-100">Восстановить</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $deleted_users->links() }}
    @endif
@endsection
