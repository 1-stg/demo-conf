<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Конференции.РФ</title>
    <link rel="stylesheet" href="{{ asset('web/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web/bootstrap-icons/bootstrap-icons.min.css') }}">
    <script src="{{ asset('web/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('web/css/base.css') }}">
</head>

<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex justify-content-center align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-buildings"></i>
                <h1 class="pb-0 mb-0 fw-bold fs-5">Конференции.РФ</h1>
            </a>
            <button class="navbar-toggler border" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    @admin
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Админ-панель
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('/admin/applications') }}">Заявки</a></li>
                                <li><a class="dropdown-item" href="{{ url('/admin/users') }}">Пользователи</a></li>
                            </ul>
                        </li>
                    @endadmin
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/feedback') }}">Обратная связь</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                        </a>
                        <ul class="dropdown-menu">
                            @guest
                                <li><a class="dropdown-item" href="{{ url('/login') }}">Вход</a></li>
                                <li><a class="dropdown-item" href="{{ url('/register') }}">Регистрация</a></li>
                            @endguest

                            @auth
                                <li><a class="dropdown-item" href="{{ url('/profile') }}">Профиль</a></li>
                                <li><a class="dropdown-item" href="{{ url('/create-application') }}">Создать заявку</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ url('/logout') }}">Выйти</a></li>
                            @endauth
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="min-dvh-90 container mt-4 background-background">
    @yield('main')
</main>

<footer class="text-center p-3">
    <h4 class="fs-5">&copy; 2026.</h4>
</footer>

<body>
</body>

</html>
