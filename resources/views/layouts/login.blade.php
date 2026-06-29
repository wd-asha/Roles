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
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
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
                           class="nav__item nav__item_default">
                            {{ __('messages.Questionnaires') }}
                        </a>
                        @endguest
                        @auth
                            <!-- Анкеты -->
                            <a href="{{ route('questionnaires') }}"
                               class="nav__item nav__item_login">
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
                            @if(auth()->user()->is_admin !== 1)
                                <a href="{{ route('support.index') }}"
                                   class="nav__item nav__item_default">
                                    {{ __('messages.Support') }}
                                </a>
                            @endif
                        @else
                            <!-- Вход, регистрация -->
                            <div class="btn__group">
                                <a href="{{ route('login') }}"
                                   class="nav__item nav__item_login nav__item_active">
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

    <div class="login__box">
        @yield('content')
    </div>

    {{--<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>--}}
    </body>
</html>
