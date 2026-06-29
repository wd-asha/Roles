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
               class="btn btn-success mb-2"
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
        </div>
        <!-- end menu -->

        <!-- Panel -->
        <div class="panel">
            <div class="panel__caption">
                <h4>Пользователи</h4>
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
                <!-- Форма поиска -->
                <form method="GET"
                      action="{{ route('admin.users.index') }}"
                      class="panel__filter"
                >
                    <div class="d-flex justify-content-between">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Поиск по email или имени"
                            class="form-control mr-2"
                        >
                        <button
                            class="btn btn-primary btn-sm mr-2">
                            Найти
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}"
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
                    <th>ID</th>
                    <th>Email</th>
                    <th>Имя</th>
                    <th>Регистрация</th>
                    <th>Модерация</th>
                    <th>Статус анкеты</th>
                    <th>Действия</th>
                    <th>Создана</th>
                </tr>
            </thead>

            <tbody>
            @forelse($users as $user)
                <tr
                style="
                @if($user->is_blocked == 1)
                    background-color: rgba(255, 100, 100, .2);
                @endif
                "
                >
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    <td>
                    @if($user->profile)
                        @if($user->profile->is_active == 1 && $user->profile->status !== 'pending' && $user->is_blocked !== 1)
                            <form method="POST"
                                  action="{{ route('admin.profiles.block', $user->profile) }}"
                                  class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Заблокировать анкету?')">
                                    Бан
                                </button>
                            </form>
                        @endif
                        @if($user->profile->is_active == 1 && $user->profile->status !== 'pending' && $user->profile->status !== 'rejected' && $user->is_blocked == 1)
                            <form method="POST"
                                  action="{{ route('admin.profiles.unblock', $user->profile) }}"
                                  class="mb-2">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-sm"
                                        onclick="return confirm('Разблокировать анкету?')">
                                    Разбан
                                </button>
                            </form>
                        @endif
                    @endif
                    </td>
                    <!-- Статус анкеты -->
                    <td
                        @if($user->profile && $user->profile->status === 'pending')
                            style="color: hotpink; font-weight: 500;"
                        @endif
                        @if($user->profile && $user->profile->status === 'approved')
                            style="color: darkgreen; font-weight: 500;"
                        @endif
                        @if($user->profile && $user->profile->status === 'rejected')
                            style="color: #f61500; font-weight: 600;"
                        @endif
                    >
                        @if($user->profile)
                            @if($user->profile->status === 'pending')
                                На модерации
                            @elseif($user->profile->status === 'approved')
                                Одобрена
                            @else
                                <span style="color: red; font-weight:bold;">Отклонена</span>
                            @endif
                        @else
                            <span>Нет анкеты</span>
                        @endif
                    </td>

                    {{-- Действия --}}
                    <td class="td__link">
                        @if($user->profile)

                            {{-- Есть анкета --}}
                            <a href="{{ route('admin.profiles.show', $user->profile) }}">
                                Смотреть анкету
                            </a>

                        @else
                            {{-- Нет анкеты --}}
                            <form
                                method="POST"
                                action="{{ route('admin.profiles.createForUser', $user) }}"
                                style="display:inline;">
                                @csrf
                                <button
                                    class="btn btn-success btn-sm"
                                    onclick="return confirm('Создать анкету для пользователя?')">
                                    Создать анкету
                                </button>
                            </form>

                        @endif
                    </td>
                    <td>
                        @if($user->profile)
                            {{ $user->profile->created_at->format('Y-m-d') }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Нет пользователей</td>
                </tr>
            @endforelse
            </tbody>
        </table>

            <!-- Пагинация с сохранением поиска -->
            <div>
                {{ $users->appends(request()->query())->links() }}
            </div>
        </div>
        <!-- end panel -->
    </div>
@endsection

