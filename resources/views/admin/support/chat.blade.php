@extends('layouts.admin')
@section('content')

    <div
        class="container-fluid d-flex flex-wrap"
        style="
        max-width: 1280px;
        margin: 1rem auto;"
    >
        <!-- Menu -->
        <div
            class="pt-4 d-flex justify-content-between"
            style="width: 100%;"
        >
            <a href="{{ route('admin.dashboard') }}"
               type="button"
               class="btn btn-info mb-2"
               style="width: 19%"
            >
                Панель управления
            </a>
            <a href="{{ route('admin.users.index') }}"
               type="button"
               class="btn btn-info mb-2"
               style="width: 19%"
            >
                Пользователи
                @if($blockedCount > 0)
                    <span class="badge badge-danger">{{ $blockedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.profiles.index') }}"
               type="button"
               class="btn btn-info mb-2"
               style="width: 19%"
            >
                Анкеты
                @if($pendingCount > 0)
                    <span class="badge badge-warning">{{ $pendingCount }}</span>
                @endif
                @if($rejectedCount > 0)
                    <span class="badge badge-danger">{{ $rejectedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.reports') }}"
               type="button"
               class="btn btn-info mb-2"
               style="width: 19%"
            >
                Жалобы
                @if($reportsPendingCount > 0)
                    <span class="badge badge-warning">{{ $reportsPendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.support.index') }}"
               type="button"
               class="btn btn-success mb-2"
               style="width: 19%"
            >
                Поддержка
                @if($unreadSupportCount > 0)
                    <span class="badge badge-warning">{{ $unreadSupportCount }}</span>
                @endif
            </a>
            {{--<div
                style="width: 16%"
            >--}}
            {{-- на выход --}}
            {{--<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button type="button" class="btn btn-info w-100" onclick="document.getElementById('logout-form').submit();">Выход</button>--}}
            {{--</div>--}}
        </div>
        <!-- end menu -->

        <!-- Panel -->
        <div class="panel">
            <div class="panel__caption">
                <h4>Чат с {{ $user->name }} ({{ $user->email }})</h4>
            </div>
            <div
                class="chat-box border p-3 mb-3 chat__box"
            >
                @foreach($messages as $msg)
                    <p
                        class="mb-2 {{ $msg->from_support ? 'text-success' : 'text-primary' }}"
                    >
                        <strong>
                            {{ $msg->from_support ? 'Поддержка:' : $user->name.':' }}
                        </strong>
                        <br>
                        {{ $msg->message }}
                        <br>
                        <small>
                            {{ $msg->created_at->format('H:i d.m.Y') }}
                        </small>
                    </p>
                @endforeach
            </div>

    <form
        action="{{ route('admin.support.sendMessage') }}"
        method="POST"
        class="chat__form"
    >
        @csrf
        <input
            type="hidden"
            name="user_id"
            value="{{ $user->id }}"
        >
        <div class="input-group">
            <input
                type="text"
                name="message"
                class="form-control mr-3"
                placeholder="Введите сообщение..."
                required
            >
            <button
                class="btn
                btn-success
                btn-sm"
                type="submit"
            >
                Отправить
            </button>
        </div>
    </form>

        </div>
        <!-- end panel -->
    </div>
@endsection
