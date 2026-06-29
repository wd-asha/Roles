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
               class="btn btn-success mb-2"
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
                <h4>Анкеты</h4>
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

            <div class="panel__filters">
                {{-- Фильтр --}}
                <form method="GET" class="panel__filter">
                    <div class="d-flex justify-content-between">
                        <select
                            name="status"
                            class="form-control mr-2"
                            id="exampleFormControlSelect1"
                        >
                            <option value="">Все</option>
                            <option value="pending" @selected(request('status')=='pending')>На модерации</option>
                            <option value="approved" @selected(request('status')=='approved')>Одобрена</option>
                            <option value="rejected" @selected(request('status')=='rejected')>Отклонена</option>
                        </select>
                        <button
                            class="btn btn-primary btn-sm"
                        >
                            Фильтр
                        </button>
                    </div>
                </form>

                <!-- Форма поиска -->
                <form method="GET" action="{{ route('admin.profiles.index') }}" class="panel__filter">
                    <div class="d-flex justify-content-between">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Поиск по email или имени"
                            class="form-control mr-2"
                        >
                        <button class="btn btn-primary btn-sm mr-2">Найти</button>
                        @if(request('search'))
                            <a href="{{ route('admin.profiles.index') }}"
                               class="btn btn-secondary btn-sm"
                            >
                                Сброс
                            </a>
                        @endif
                    </div>
                </form>
                <!-- конец форма поиска -->
            </div>

            {{-- Таблица --}}
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th
                            colspan="4"
                            class="text-center"
                            style="background-color: rgba(220, 220, 240, 1);"
                        >
                            Пользователь</th>
                        <th
                            colspan="4"
                            class="text-center"
                            style="background-color: rgba(200, 240, 200, 1);"
                        >
                            Анкета</th>
                    </tr>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Статус</th>
                        <th>Модерация</th>
                        <th>Действия</th>
                        <th>Создана</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($profiles as $profile)
                <tr
                style="
                @if($profile->status === 'rejected')
                    background-color: rgba(255, 100, 100, .2);
                @endif
                "
                >
                    <td>{{ $profile->id }}</td>

                    {{-- Фото (главное) --}}
                    <td>
                        @php
                            $photo = $profile->photos->firstWhere('is_main', true)
                                     ?? $profile->photos->first();
                        @endphp
                        @if($photo)
                            <img src="{{ asset('storage/'.$photo->path) }}" width="50" alt="">
                        @else
                            нет фото
                        @endif
                    </td>

                    <td>{{ $profile->user->name }}</td>
                    <td>{{ $profile->user->email }}</td>

                    {{-- Статус --}}
                    <td
                        @if($profile->status === 'pending')
                            style="color: hotpink; font-weight: 500; font-size: .9rem"
                        @endif
                        @if($profile->status === 'approved')
                            style="color: darkgreen; font-weight: 500; font-size: .9rem"
                        @endif
                        @if($profile->status === 'rejected')
                            style="color: #f61500; font-weight: 500; font-size: .9rem"
                        @endif
                    >
                        @if($profile->status === 'pending')
                            На модерации
                        @elseif($profile->status === 'approved')
                            Одобрена
                        @else
                            Отклонена
                        @endif
                    </td>

                    <!-- Модерация -->
                    <td class="d-flex flex-column">
                        @if($profile->status == 'pending' OR $profile->status == 'rejected')
                            {{-- Одобрить --}}
                            <form method="POST"
                                  class="mb-2"
                                  action="{{ route('admin.profiles.approve', $profile) }}"
                                  style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Одобрить анкету?')"
                                    style="font-size: .9rem;"
                                >
                                    Одобрить
                                </button>
                            </form>
                        @endif
                        @if($profile->status == 'pending'OR $profile->status == 'approved')
                            {{-- Отклонить --}}
                            <form method="GET"
                                  action="{{ route('admin.profiles.reject', $profile) }}"
                                  style="display:inline;"
                                  class="mb-2">
                                @csrf
                                <button
                                    type="submit"
                                    class="btn btn-warning btn-sm"
                                    style="font-size: .9rem;"
                                >
                                    Отклонить
                                </button>
                            </form>
                        @endif
                        @if($profile->status === 'approved' && $profile->is_active !== 1)
                            <form method="POST"
                                  class="mb-2"
                                  action=""
                                  style="display:inline;">
                                @csrf
                                <button
                                    class="btn btn-success"
                                    onclick="return confirm('Опубликовать анкету?')"
                                    style="font-size: .9rem;"
                                >
                                    Опубликовать
                                </button>
                            </form>
                        @endif
                        {{--@if($profile->is_active == 1 && $profile->status !== 'pending' && $profile->user->is_blocked !== 1)
                            <form method="POST"
                                  action="{{ route('admin.profiles.block', $profile) }}"
                                  class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-danger"
                                        onclick="return confirm('Заблокировать анкету?')">
                                    Бан
                                </button>
                            </form>
                        @endif
                        @if($profile->is_active == 1 && $profile->status !== 'pending' && $profile->status !== 'rejected' && $profile->user->is_blocked == 1)
                            <form method="POST"
                                  action="{{ route('admin.profiles.unblock', $profile) }}"
                                  class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success"
                                        onclick="return confirm('Разблокировать анкету?')">
                                    Разбан
                                </button>
                            </form>
                        @endif--}}
                    </td>

                    {{-- Действия --}}
                    <td style="white-space: nowrap;">
                        <a href="{{ route('admin.profiles.show', $profile) }}"
                           class="btn btn-success btn-sm"
                           style="font-size: .9rem;"
                        >
                            Смотреть
                        </a>
                    </td>
                    <td style=" font-size: .9rem">
                        {{ $profile->created_at->format('Y-m-d') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Нет анкет</td>
                </tr>
            @endforelse
            </tbody>
            </table>

            {{-- Пагинация --}}
            <div style="margin-top:20px;">
                {{ $profiles->appends(request()->query())->links() }}
            </div>
        </div>
        <!-- end panel -->
    </div>
@endsection
