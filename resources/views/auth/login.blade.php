@extends('layouts.login')
@section('content')

    <!-- ЛОГИН -->
    <div class="welcome__form__single" id="loginForm">
        <h4>{{ __('messages.Log in to account') }}</h4>

        <form method="POST" action="{{ route('login') }}" class="welcome__form__form">
            @csrf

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
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       id="showRegister"
                       class="welcome__form__link"
                    >
                        {{ __('messages.Don\'t have an account yet?') }}
                    </a>
                @endif
            </div>

            <div class="welcome__form__btn">
                <button type="submit">
                    {{ __('messages.Log in') }}
                </button>
            </div>
            @if($errors->any())
                <div id="welcome__form__error">
                    {{ __('messages.Incorrect login or password') }}
                </div>
            @endif
        </form>
    </div>

@endsection
