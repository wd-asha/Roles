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
                <h4>Поддержка пользователей</h4>
            </div>

            {{-- Уведомления --}}
            @if(session('success'))
                <div
                    style="
                    color: green;
                    padding: .66rem;
                    margin-bottom: .66rem;
                    text-align: center;
                    background-color: rgba(0, 255, 0 , .1)"
                >
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div
                    style="
                    color:red;
                    padding: .66rem;
                    margin-bottom: .66rem;
                    text-align: center;
                    background-color: rgba(255, 0, 0 , .1)"
                >
                    {{ session('error') }}
                </div>
            @endif

            <ul
                class="list-group mt-4 mb-4 pt-3 pb-3"
            >
                @foreach($users as $user)
                    <li
                        class="list-group-item d-flex justify-content-between align-items-center
                        {{ $user->unread_count > 0 ? 'list-group-item-warning' : '' }}"
                    >
                        <div>
                            {{ $user->name }} ({{ $user->email }})
                            @if($user->unread_count > 0)
                                <span class="badge badge-danger ml-2">
                                {{ $user->unread_count }}
                            </span>
                            @endif
                        </div>
                        <a href="{{ route('admin.support.chat', $user->id) }}"
                           class="btn btn-sm btn-primary">
                            Открыть чат
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <!-- end panel -->
    </div>
@endsection
