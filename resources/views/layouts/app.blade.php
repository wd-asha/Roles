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
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    </head>
    <body>

    <header class="header">
        <div class="wrapper">
            <div class="toper">
                <div class="logo">
                    <h1>Sweet&nbsp;Date</h1>
                    <img src="{{ asset('images/logo.png') }}" alt="">
                </div>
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
                        @else
                            <!-- Вход, регистрация -->
                            <div class="btn-group" role="group">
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
            @php
                $activeForm = old('form_type', 'login');
            @endphp
            <div class="welcome" id="authPanel">
                <!-- РЕГИСТРАЦИЯ -->
                <div class="welcome__form {{ $activeForm === 'register' ? '' : 'hidden' }} welcome__form__absolute"
                     id="registerForm">
                    <h4>{{ __('messages.Create an account') }}</h4>
                    <form method="POST" action="{{ route('register') }}" class="welcome__form__form">
                        @csrf
                        <input type="hidden" name="form_type" value="register">
                        <div class="welcome__form__control">
                            <label for="name">{{ __('messages.Name') }}</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                        </div>
                        <div class="welcome__form__control">
                            <label for="email">{{ __('messages.Email') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="welcome__form__control">
                            <label for="password">{{ __('messages.Password') }}</label>
                            <input id="password" type="password" name="password" required>
                        </div>
                        <div class="welcome__form__control">
                            <label for="password_confirmation">{{ __('messages.Confirm Password') }}</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                        </div>
                        <div class="welcome__form__text">
                            <a href="#" id="showLogin" class="welcome__form__link">
                                {{ __('messages.Already registered?') }}
                            </a>
                        </div>
                        <div class="welcome__form__btn">
                            <button type="submit">
                                {{ __('messages.Register') }}
                            </button>
                        </div>
                        @if(old('form_type') === 'register' && $errors->any())
                            <div id="welcome__form__error">
                                {{ __('messages.The passwords do not match') }}
                            </div>
                        @endif
                    </form>
                </div>
                <!-- ЛОГИН -->
                <div class="welcome__form {{ $activeForm === 'login' ? '' : 'hidden' }}"
                     id="loginForm">
                    <h4>{{ __('messages.Log in to account') }}</h4>
                    <form method="POST" action="{{ route('login') }}" class="welcome__form__form">
                        @csrf
                        <input type="hidden" name="form_type" value="login">
                        <div class="welcome__form__control">
                            <label for="login_email">{{ __('messages.Email') }}</label>
                            <input id="login_email" type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="welcome__form__control">
                            <label for="login_password">{{ __('messages.Password') }}</label>
                            <input id="login_password" type="password" name="password" autocomplete="new-password" required>
                        </div>
                        <div class="welcome__form__text">
                            @if (Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="welcome__form__link"
                                >
                                    {{ __('messages.Forgot your password?') }}
                                </a>
                            @endif
                        </div>
                        <div class="welcome__form__text">
                            <a href="#"
                               id="showRegister"
                               class="welcome__form__link"
                            >
                                {{ __('messages.Don\'t have an account yet?') }}
                            </a>
                        </div>
                        <div class="welcome__form__btn">
                            <button type="submit">
                                {{ __('messages.Log in') }}
                            </button>
                        </div>
                        @if(old('form_type') === 'login' && $errors->any())
                            <div id="welcome__form__error">
                                {{ __('messages.Incorrect login or password') }}
                            </div>
                        @endif
                    </form>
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

    {{--<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>--}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const registerForm = document.getElementById('registerForm');
            const loginForm = document.getElementById('loginForm');
            document.getElementById('showLogin').addEventListener('click', function (e) {
                e.preventDefault();
                registerForm.classList.add('hidden');
                loginForm.classList.remove('hidden');
            });
            document.getElementById('showRegister').addEventListener('click', function (e) {
                e.preventDefault();
                loginForm.classList.add('hidden');
                registerForm.classList.remove('hidden');
            });
        });
    </script>
    </body>
</html>
