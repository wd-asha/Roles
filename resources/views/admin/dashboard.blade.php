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
               class="btn btn-success mb-2"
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
               class="btn btn-info mb-2"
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
                <h4>Панель управления</h4>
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

            <!-- Карточки -->
            <div class="d-flex justify-content-between mt-4 mb-5 p-0">
                <!-- Пользователи -->
                <div class="card">
                    <div class="card-body" style="position:relative;">
                        <div class="d-flex mb-2">
                            <div style="width: 30px; height: 30px;">
                                <img src="{{ asset('icons/user.png') }}" alt="" style="width: 100%;">
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <h5>Пользователи</h5>
                        </div>
                        <div
                            style="
                            position: absolute;
                            right: 1rem;
                            top: 1rem;
                            font-size: 1.5rem"
                        >
                            {{ $usersCount }}
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>Без анкет: </div>
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 600;
                                line-height: 1.5rem"
                            >
                                {{ $usersNotProfile }}
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-0 pb-0">
                                <div>Заблокировано: </div>
                                <div
                                    style="
                                    text-align: right;
                                    font-size: 1rem;
                                    font-weight: 600;
                                    line-height: 1.5rem"
                                >
                                    {{ $blockedCount }}
                                </div>
                            </div>
                    </div>
                </div>
                <!-- конец пользователи -->
                <!-- Анкеты -->
                <div class="card">
                    <div class="card-body"
                         style="
                         position:relative;"
                    >
                        <div class="d-flex mb-2">
                            <div
                                style="
                                width: 35px;
                                height: 35px;"
                            >
                                <img src="{{ asset('icons/questionnaire.png') }}"
                                     alt=""
                                     style="
                                     width: 100%;"
                                >
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <h5>Анкеты</h5>
                        </div>
                        <div
                            style="
                            position: absolute;
                            right: 1rem;
                            top:1rem;
                            font-size: 1.5rem"
                        >
                            {{ $profilesCount }}
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>На модерации: </div>
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 600;
                                line-height: 1.5rem">
                                {{ $pendingCount }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-0 pb-0">
                            <div>Одобрено: </div>
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 600;
                                line-height: 1.5rem"
                            >
                                {{ $approvedCount }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-0 pb-0">
                                <div>Отклонено: </div>
                                <div
                                    style="text-align: right;
                                    font-size: 1rem;
                                    font-weight: 600;
                                    line-height: 1.5rem"
                                >
                                    {{ $rejectedCount }}
                                </div>
                            </div>
                    </div>
                </div>
                <!-- конец анкеты -->
                <!-- Жалобы -->
                <div class="card">
                    <div class="card-body"
                         style="
                         position:relative;
                         "
                    >
                        <div class="d-flex mb-2">
                            <div
                                style="
                                width: 30px;
                                height: 30px;"
                            >
                                <img src="{{ asset('icons/complain.png') }}"
                                     alt=""
                                     style="width: 100%;">
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <h5>Жалобы</h5>
                        </div>
                        <div
                            style="
                            position: absolute;
                            right: 1rem;
                            top:1rem;
                            font-size: 1.5rem"
                        >
                            {{ $reportsCount }}
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>На модерации: </div>
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 600;
                                line-height: 1.5rem"
                            >
                                {{ $reportsPendingCount }}
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-0 pb-0">
                            <div>Рассмотрено: </div>
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 600;
                                line-height: 1.5rem"
                            >
                                {{ $reportsReviewedCount }}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- конец жалобы -->
                <!-- Администрирование -->
                <div class="card"
                     style="
                     background-color: rgba(100, 100, 255, .2);
                     width: 22%;"
                >
                    <div class="card-body"
                         style="
                         position:relative;
                         "
                    >
                        <div class="d-flex mb-2">
                            <div
                                style="
                                width: 30px;
                                height: 30px;"
                            >
                                <img src="{{ asset('icons/user.png') }}"
                                     alt=""
                                     style="width: 100%;">
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-2">
                            <h5>Администраторы</h5>
                        </div>
                        <div
                            style="
                            position: absolute;
                            right: 1rem;
                            top:1rem;
                            font-size: 1.5rem"
                        >
                            {{ $usersAdminCount }}
                        </div>

                        <div class="d-flex justify-content-between mb-0 pb-0">
                            <div
                                style="
                                text-align: right;
                                font-size: 1rem;
                                font-weight: 300;
                                line-height: 1.5rem;"
                            >
                                Сайт открыт
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.admins.index') }}"
                               type="button"
                               class="btn btn-primary mt-3"
                               style="width: 85%"
                            >
                                Управлять
                            </a>
                        </div>
                    </div>
                </div>
                <!-- конец администрирование -->
            </div>
            <!-- конец карточки  -->

            <!-- Диалоги -->
            <div
                class="container-fluid"
                style="width: 100%; margin: 0 auto; padding: 0;"
            >
                @if(isset($conversations) && $conversations->count())
                    <div class="card w-75">
                        <div class="card-header pt-2 pb-1" style="background-color: lightgrey;">
                            <h5>Диалоги с пользователями</h5>
                        </div>
                        <div class="card-body p-2" style="background-color: rgba(0, 0, 0, .06);">
                            @foreach($conversations as $conversation)
                                @php
                                    $otherUser = $conversation->getOtherUser(auth()->id());
                                    $lastMessage = $conversation->messages->first();
                                @endphp
                                <div class="d-flex justify-content-between align-items-center mb-1 p-3" style="background-color: white;">
                                    <!-- Пользователь -->
                                    <div>
                                        <strong>Беседа с {{ $otherUser->name }}:</strong>
                                        <span>
                                @if($conversation->unread_count > 0)
                                                <span style="
                                        background: red;
                                        color: white;
                                        border-radius: 50%;
                                        padding: 3px 8px;
                                        font-size: 12px;
                                        margin-left: 5px;">
                                        {{ $conversation->unread_count }}
                                    </span>
                                            @endif
                            </span>
                                        <br>
                                        @php
                                            $isMine = $lastMessage && $lastMessage->sender_id == auth()->id();
                                            $isUnread = $conversation->unread_count > 0;
                                        @endphp
                                        @if($lastMessage)
                                            <small style="color: gray; font-weight: {{ $isUnread ? 'bold' : 'normal' }};">
                                                {{ $lastMessage->created_at->format('H:i') }}
                                                {{ $isMine ? 'Вы: ' : $otherUser->name . ': ' }}
                                                {{ Str::limit($lastMessage->body, 50) }}
                                            </small>
                                        @else
                                            <small style="color: gray;">Нет сообщений</small>
                                        @endif
                                    </div>
                                    <!-- Дата + кнопка -->
                                    <div class="text-end">
                                        @if($lastMessage)
                                            <div style="font-size: 12px; color: gray;">
                                                Начата: {{ $lastMessage->created_at->format('d.m H:i') }}
                                            </div>
                                        @endif
                                        <a href="{{ route('messages.show', $conversation) }}"
                                           class="btn btn-sm btn-primary mt-1">
                                            Открыть
                                        </a>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>
        <!-- end panel -->

    </div>


@endsection
