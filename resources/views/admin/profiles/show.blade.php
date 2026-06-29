@extends('layouts.admin')
@section('content')
    <div class="container-fluid d-flex flex-wrap" style="max-width: 1280px; margin: auto;">
        <!-- Меню -->
        <div
            class="pt-4 pr-4 d-flex justify-content-between"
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
        <!-- конец меню -->

        <!-- Контент -->
        <div class="w-75 pl-4" style="margin: 0 auto;">
            <div class="mt-4 mb-4">
                <h2>Модерация</h2>
            </div>

            {{-- Уведомление --}}
            @if(session('success'))
                <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:5px;">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:15px; border-radius:5px;">
                    {{ session('error') }}
                </div>
            @endif

            @if($profile)

                <!-- Карточка пользователя -->
                <div class="card mb-4 w-100">
                    <div class="card-header" style="background-color: lightgrey;">
                        <h5>ID пользователя: {{ $profile->user->id }}</h5>
                    </div>
                    <div class="card-body">
                        <table style="width: 100%">
                            <tr>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Имя: </td>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                    {{ $profile->user->name ? $profile->user->name : 'не указано'}}
                                </td>
                            </tr>
                            <tr>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Email: </td>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                    {{ $profile->user->email ? $profile->user->email : 'не указано'}}
                                </td>
                            </tr>
                            <tr>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Дата регистрации: </td>
                                <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                    {{ $profile->user->created_at ? $profile->user->created_at : 'не указано'}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                <!--конец карточка пользователя -->
                <!-- Анкета -->
                <div class="card w-100" style="margin: 0 auto;">
                    <div class="card-header" style="background-color: lightgrey;">
                        <h5>ID анкеты: {{ $profile->id }}</h5>
                    </div>
                    <div class="card-body p-4 d-flex sm:justify-content-between align-items-start" style="flex-wrap: wrap;">
                        <!-- Фотографии -->
                        <div class="d-flex justify-content-start flex-wrap" style="width: 33.33%;">
                            <!-- Главное -->
                            <div class="mb-2" style="width: 96%;">
                                @if($profile->mainPhoto)
                                    <img
                                        src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                        alt=""
                                        class="w-100 open-photo"
                                        data-src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                        style="cursor:pointer;">
                                @endif
                            </div>
                            <!-- Остальные-->
                            <div class="d-flex justify-content-start w-100 flex-wrap">
                                @foreach($profile->photos->where('is_main', false) as $photo)
                                    <span class="mr-2 mb-2" style="width: 46.4%">
                                    <img
                                        src="{{ asset('storage/'.$photo->path) }}"
                                        alt=""
                                        class="w-100 open-photo"
                                        data-src="{{ asset('storage/'.$photo->path) }}"
                                        style="cursor:pointer;">
                                </span>
                                @endforeach
                            </div>
                        </div>
                        <!-- Данные -->
                        <div class="pl-5 d-flex" style="flex-wrap: wrap; width: 66.66%;">
                            <h4>{{ $profile->user->name }}</h4>
                            <table class="w-100 mb-2">
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Возраст: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->user->birth_date ? \Carbon\Carbon::parse($profile->user->birth_date)->age : 'не указан' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Страна: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->country ? $profile->country : 'не указана'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Город: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->town ? $profile->town : 'не указан'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Рост: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->height ? $profile->height : 'не указан'}} см.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Вес: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->weight ? $profile->weight : 'не указан'}} кг.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Семейное положение: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->material ? $profile->material : 'не указано'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Дети: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->children ? $profile->children : 'не указано'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Родной язык: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->language ? $profile->language : 'не указан'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Цель знакомства: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->reason ? $profile->reason : 'не указана'}}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Дата создания: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        {{ $profile->created_at ? $profile->created_at : 'не указана'}}
                                    </td>
                                </tr>
                            </table>
                            <table class="w-100">
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white; width: 28.33%;">Статус: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white; width: 71.66%;">
                                        @if($profile->status === 'pending')
                                            <span style="color: orange; font-weight:bold;">На модерации</span>
                                        @elseif($profile->status === 'approved')
                                            <span style="color: green; font-weight:bold;">Одобрено</span>
                                        @else
                                            <span style="color: red; font-weight:bold;">Отклонено</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Видимость: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        @if($profile->is_active === 1)
                                            <span style="color: green; font-weight:bold;">Опубликовано</span>
                                        @else
                                            <span style="color: orange; font-weight:bold;">Не опубликовано</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">Блокировка: </td>
                                    <td style="background-color: rgba(0,0,0,.06); padding: .5rem 1rem; border: 4px solid white;">
                                        @if($profile->user->is_blocked !== 1)
                                            <span style="color: green; font-weight:bold;">Нет блокировок</span>
                                        @else
                                            <span style="color: red; font-weight:bold;">Заблокировано</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <!-- конец данные -->

                        <!-- Message box -->
                        <div class="w-100">
                            @if($profile->status === 'rejected')
                                <div class="alert alert-danger mt-2" role="alert">
                                    Анкета отклонена по причине: {{ $profile->rejection_reason }}
                                </div>
                            @endif
                        </div>
                        <!-- Кнопки -->
                        <div class="d-flex justify-content-between pt-4">
                            <div class="mr-2">
                                @if($profile->status == 'pending' OR $profile->status == 'rejected')
                                    <form method="POST" action="{{ route('admin.profiles.approve', $profile) }}" style="display: inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success">Одобрить</button>
                                    </form>
                                @endif
                                @if($profile->status == 'pending' OR $profile->status == 'approved')
                                    <form method="GET" action="{{ route('admin.profiles.reject', $profile) }}" style="display: inline-block">
                                        @csrf
                                        <button class="btn btn-danger">Отклонить</button>
                                    </form>
                                @endif
                            </div>
                            <div class="mr-2">
                                @if($profile->is_active == 1 && $profile->status !== 'pending' && $profile->user->is_blocked !== 1)
                                    <form method="POST" action="{{ route('admin.profiles.block', $profile) }}" style="display:inline-block;">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-danger"
                                                onclick="return confirm('Заблокировать анкету?')">
                                            Бан
                                        </button>
                                    </form>
                                @endif
                                @if($profile->is_active == 1 && $profile->status !== 'pending' && $profile->status !== 'rejected' && $profile->user->is_blocked == 1)
                                        <form method="POST" action="{{ route('admin.profiles.unblock', $profile) }}" style="display:inline-block;">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-success"
                                                    onclick="return confirm('Разблокировать анкету?')">
                                                Разбан
                                            </button>
                                        </form>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('admin.profiles.index') }}" class="btn btn-secondary">Отмена</a>
                            </div>
                        </div>
                        <!-- конец кнопки -->
                    </div>
                    <!-- конец card-body -->
                </div>
                <!-- конец анкета -->
            @else
                <p>Анкета еще не создана</p>
            @endif
        </div>
        <!-- конец контент -->
    </div>
@endsection
