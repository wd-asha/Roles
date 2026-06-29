@extends('layouts.chat')
@section('content')

<div class="messages__box">
    <div class="messages__header">
        <h2
            class="messages__header__title"
        >
            {{ __('messages.Dialogue with') }} {{ $otherUser->name }}
            @if($otherUser->profile?->town)
                ({{ $otherUser->profile->town }})
            @endif
        </h2>
        <div class="messages__header__btn">
            @if($otherUser->profile)
                <a href="{{ route('profile.show', $otherUser->profile->id) }}">
                    {{ __('messages.Questionnaire') }}
                </a>
            @endif
        </div>
    </div>
    <div class="messages">
        @foreach($messages as $message)
            @php $isMe = $message->sender_id == auth()->id(); @endphp
            <div
                style="
                display: flex;
                 {{ $isMe ? 'justify-content: flex-end' : 'justify-content: flex-start' }}"
            >
                <div style="margin-bottom: .5rem;">
                    <!-- Имя автора -->
                    <div
                        class="message__author"
                    style="
                    {{ $isMe ? 'text-align:right' : 'text-align:left' }}"
                    >
                        {{ $isMe ? __('messages.You').':' : $message->sender->name }}
                    </div>
                    <!-- Сообщение -->
                    <div class="message" style="{{ $isMe ? 'background-color: bisque' : 'background-color: white' }};">
                        {{ $message->body }}
                    </div>
                    <!-- Время -->
                    <div
                        class="message__time"
                        style="
                    {{ $isMe ? 'text-align:right' : 'text-align:left' }}"
                    >
                        {{ $message->created_at->format('H:i') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <form
        method="POST"
        action="{{ route('messages.send', $conversation) }}"
        class="message__form"
    >
        @csrf
        <textarea
            name="body"
            class="message__form__textarea"
            required
            autofocus
        ></textarea>
        <button
            class="message__btn"
        >
            {{ __('messages.Send') }}
        </button>
        <a href="{{ route('dashboard') }}"
            class="message__btn"
        >
            {{ __('messages.Cancel') }}
        </a>

    </form>

    </div>

    @endsection
