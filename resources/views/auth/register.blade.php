@extends('layouts.register')
@section('content')

    <!-- РЕГИСТРАЦИЯ -->
    <div class="welcome__form__single" id="registerForm">
        <h4>{{ __('messages.Create an account') }}</h4>
        <form method="POST" action="{{ route('register') }}" class="welcome__form__form">
            @csrf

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
                <input id="password" type="password" name="password" autocomplete="new-password" required>
            </div>

            <div class="welcome__form__control">
                <label for="password_confirmation">{{ __('messages.Confirm Password') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>

            <div class="welcome__form__text">
                <a href="{{ route('login') }}" id="showLogin" class="welcome__form__link">
                    {{ __('messages.Already registered?') }}
                </a>
            </div>

            <div class="welcome__form__btn">
                <button type="submit">
                    {{ __('messages.Register') }}
                </button>
            </div>
            @if($errors->any())
                <div id="welcome__form__error">
                    {{ __('messages.The passwords do not match') }}
                </div>
            @endif
        </form>
    </div>

@endsection
