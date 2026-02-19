<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GameZone') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/public/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="container">
                <a class="navbar-brand" href="{{ route('why') }}">
                    <i class="bi bi-controller me-2"></i>
                    {{ config('app.name', 'GameZone') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('why') }}">{{ __('О нас') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('catalog') }}">{{ __('Каталог игр') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('map') }}">{{ __('Где нас найти') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('add_product') }}">{{ __('Добавить игру') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders') }}">{{ __('Заказы') }}</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart') }}">
                                <i class="bi bi-cart3 me-1"></i>{{ __('Корзина') }}
                            </a>
                        </li>
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">
                                        <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('Войти') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">
                                        <i class="bi bi-person-plus me-1"></i>{{ __('Регистрация') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-person me-2"></i>Профиль
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>{{ __('Выйти') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <footer class="footer text-white" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);">
            <div class="container py-5">
                <div class="row">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h5 class="mb-3">
                            <i class="bi bi-controller me-2"></i>GameZone
                        </h5>
                        <p>Магазин лицензионных игр для всех платформ. Моментальная доставка ключей с 2022 года.</p>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <h5 class="mb-3">Контакты</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-geo-alt me-2"></i> г. Москва, ул. Геймерская, 42
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-telephone me-2"></i> +7 (495) 765-43-21
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-envelope me-2"></i> support@gamezone.ru
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h5 class="mb-3">Мы в соцсетях</h5>
                        <div class="social-links">
                            <a href="#" class="text-light me-3 fs-4">
                                <i class="bi bi-telegram"></i>
                            </a>
                            <a href="#" class="text-light me-3 fs-4">
                                <i class="bi bi-discord"></i>
                            </a>
                            <a href="#" class="text-light me-3 fs-4">
                                <i class="bi bi-twitch"></i>
                            </a>
                            <a href="#" class="text-light fs-4">
                                <i class="bi bi-youtube"></i>
                            </a>
                        </div>
                        <div class="mt-3">
                            <h6 class="mb-2">Принимаем к оплате:</h6>
                            <div>
                                <i class="bi bi-credit-card me-2 fs-5"></i>
                                <i class="bi bi-paypal me-2 fs-5"></i>
                                <i class="bi bi-currency-bitcoin me-2 fs-5"></i>
                                <i class="bi bi-bank me-2 fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
                <div class="text-center">
                    <p>&copy; 2023 GameZone. Все игры лицензионные. Все права защищены.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>