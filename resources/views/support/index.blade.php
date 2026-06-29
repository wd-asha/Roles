@extends('layouts.chat')
@section('content')

    <div class="messages__box">

        <!-- Контент -->
        <div class="messages__header">
            <h2 class="messages__header__title">{{ __('messages.Support') }}</h2>
            <div class="messages__header__btn"></div>
        </div>
        <div class="messages">
            @foreach($messages as $msg)
                <div style="{{ $msg->from_support ? 'color:darkred' : 'color:darkgreen' }}">
                    <small>{{ $msg->from_support ? 'Поддержка:' : 'Вы:' }}</small>
                    <br>
                    <span>{{ $msg->message }}</span>
                    <br>
                    <small>{{ $msg->created_at->format('H:i d.m.Y') }}</small>
                </div>
            @endforeach


        </div>

            <form
                action="{{ route('support.sendMessage') }}"
                method="POST"
                class="message__form"
            >
                @csrf
                <textarea
                    type="text"
                    name="message"
                    class="message__form__textarea"
                    placeholder="{{ __('messages.Enter your message') }}..."
                    required
                ></textarea>
                <button class="message__btn" type="submit">{{ __('messages.Send') }}</button>
                <a href="{{ route('dashboard') }}"
                   class="message__btn">
                    {{ __('messages.Cancel') }}
                </a>
            </form>

    </div>
@endsection
