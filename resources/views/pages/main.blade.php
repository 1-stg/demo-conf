@extends('layouts.base')

@section('main')
    @if (session('success'))
        <div class="alert alert-success rounded-4 text-center">{{ session('success') }}</div>
    @endif
    <div id="carouselExampleInterval" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <div class="carousel-item active ">
                <img src="{{ asset('web/photos/slider-1.jpg') }}" class="d-block w-100" alt="Изображение конференц-залов">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('web/photos/slider-2.jpg') }}" class="d-block w-100" alt="Изображение конференц-залов">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('web/photos/slider-3.jpg') }}" class="d-block w-100" alt="Изображение конференц-залов">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('web/photos/slider-4.webp') }}" class="d-block w-100" alt="Изображение конференц-залов">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <div class="row g-3 mt-3 mb-4 align-items-stretch">

        {{-- Приветственный блок --}}
        <div class="col-12 col-xl-6">
            <div class="home-intro h-100 rounded-4 p-4 p-lg-5 d-flex flex-column justify-content-center">
                <span class="home-label mb-3">
                    ПЛАТФОРМА МЕРОПРИЯТИЙ
                </span>

                <h1 class="home-title mb-3">
                    Находите события.
                    <span>Создавайте возможности.</span>
                </h1>

                <p class="home-description mb-0">
                    Актуальные конференции, форумы и деловые мероприятия
                    в одном месте. Выбирайте интересующие события и
                    оставляйте заявку на участие.
                </p>
            </div>
        </div>

        {{-- Поисковый блок --}}
        <div class="col-12 col-xl-6">
            <div class="home-search h-100 rounded-4 p-4 p-lg-5 d-flex flex-column justify-content-center">

                <div class="mb-4">
                    <h2 class="color-dark-blue mb-2">
                        Найдите мероприятие
                    </h2>

                    <p class="color-grey mb-0">
                        Введите название интересующей вас конференции.
                    </p>
                </div>

                <form action="/search" method="post">
                    <label for="searchText" class="form-label fw-bold color-dark-blue">
                        Поиск по мероприятиям
                    </label>

                    <div class="input-group input-group-lg">
                        <input type="search" class="form-control" id="searchText" name="searchText"
                            placeholder="Например, молодёжный форум...">

                        <button class="btn btn-primary px-4" type="submit">
                            <i class="bi bi-search"></i>
                            Найти
                        </button>
                    </div>

                    <small class="color-grey mt-2 d-block ps-1">
                        Найдите подходящее мероприятие за несколько секунд.
                    </small>
                </form>

            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-3">
        @foreach ($rooms as $room)
            <div class="col">
                <div class="card w-100 h-100 shadow-sm">
                    <img src="{{ asset("web/photos/conf/conf-$room->id.$room->photo") }}" class="card-img-top"
                        alt="Фото конференции" loading="lazy">
                    <div class="card-body d-flex flex-column gap-2 justify-content-between">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <a href="/create-application/{{ $room->id }}" class="btn btn-primary w-100 rounded-4">Подать
                            заявку</a>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
