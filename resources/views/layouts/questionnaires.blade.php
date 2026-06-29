<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        {{--<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">--}}
        <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
        <link rel="stylesheet" href="{{ asset('css/main.css') }}">
        <link rel="stylesheet" href="{{ asset('css/questionnaires.css') }}">
    </head>
    <body>

    <header class="header__questionnaires">
        <div class="wrapper">
            <div class="toper">
                <a href="{{ route('home') }}" class="logo">
                    <h1>Sweet&nbsp;Date</h1>
                    <img src="{{ asset('images/logo.png') }}" alt="">
                </a>
                <nav class="nav">
                    <!-- Меню -->
                    <div class="nav__items">
                        @guest
                        <!-- Анкеты -->
                        <a href="{{ route('questionnaires') }}"
                           class="nav__item nav__item_default nav__item_active">
                            {{ __('messages.Questionnaires') }}
                        </a>
                        @endguest
                        @auth
                            <!-- Анкеты -->
                            <a href="{{ route('questionnaires') }}"
                               class="nav__item nav__item_login nav__item_active">
                                {{ __('messages.Questionnaires') }}
                            </a>
                            <!-- Избранное -->
                            <a href="{{ route('favorites.index') }}"
                               class="nav__item nav__item_favorites">
                                {{ __('messages.Favorites') }}
                            </a>
                        @endauth
                        @auth
                            <!-- Аккаунт -->
                            <a href="{{ url('/dashboard') }}"
                               class="nav__item nav__item_account">
                                {{ __('messages.Dashboard') }}
                            </a>
                            {{-- на выход --}}
                            <form id="logout-form"
                                  action="{{ route('logout') }}"
                                  method="POST"
                                  style="display: none;"
                            >
                                @csrf
                            </form>
                            <button
                                type="button"
                                class="nav__item nav__item_exit"
                                onclick="document.getElementById('logout-form').submit();"
                            >
                                {{ __('messages.Exit') }}
                            </button>
                        @else
                            <!-- Вход, регистрация -->
                            <div class="btn__group">
                                <a href="{{ route('login') }}"
                                   class="nav__item nav__item_login">
                                    {{ __('messages.Log in') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}"
                                       class="nav__item nav__item_register">
                                        {{ __('messages.Register') }}
                                    </a>
                                @endif
                            </div>
                        @endauth
                    </div>
                </nav>
                <div class="nav__flags">
                    <!-- Флаги -->
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="nav__flags__item"
                    >
                        <img src="{{ asset('icons/kingdom.png') }}" alt="">
                    </a>
                    <a href="{{ route('lang.switch', 'ru') }}"
                       class="nav__flags__item"
                    >
                        <img src="{{ asset('icons/russia.png') }}" alt=""
                        >
                    </a>
                </div>
            </div>

        </div>
    </header>

        @yield('content')

    <div class="bg__footer">
        <footer class="footer">
            <a href="#" class="footer__link">
                Пользовательское соглашение (оферта) о порядке оказания услуг и условиях отказа
            </a>
            <a href="#" class="footer__link">
                Политика обработки персональных данных
            </a>
            <a href="#" class="footer__link">
                &copy;wd-asha.ru 2026
            </a>
        </footer>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>
