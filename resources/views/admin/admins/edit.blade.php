@extends('layouts.adminedit')
@section('content')

    <div class="container-fluid d-flex flex-wrap" style="
        max-width: 1280px;
        margin: 1rem auto;">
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
                <h4>Редактирование администратора</h4>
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
            @if ($errors->any())
                <div style="color:red">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <!-- end panel -->

        <!-- Карточка администратора -->
        <div class="card">
            <div class="card__header">
                <h5>ID администратора: {{ $admin->id }}</h5>
            </div>
            <div class="card__body">
                <form
                    method="POST"
                    action="{{ route('admin.admin.update', $admin->id) }}"
                    style="width: 100%"
                >
                    @csrf
                    @method('PATCH')
                    <table style="width: 100%">
                        <tr>
                            <td class="td__33">Имя: </td>
                            <td class="td__66">
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $admin->name) }}"
                                >
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Email: </td>
                            <td class="td__66">
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $admin->email) }}"
                                >
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Новый пароль:</td>
                            <td class="td__66">
                                <input
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                ><br>
                                <small>Оставьте пустым, если пароль менять не нужно</small>
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Подтверждение пароля:</td>
                            <td class="td__66">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                ><br>
                                <small>Оставьте пустым, если пароль менять не нужно</small>
                            </td>
                        </tr>
                    </table>
                    <div class="buttons__box__account">
                        <div class="buttons__box_left">
                            <button
                                class="btn"
                                type="submit"
                            >
                                Сохранить
                            </button>
                            <a href="{{ route('admin.admins.index') }}"
                               type="button"
                            >
                                Отмена
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--конец карточка администратора-->
    </div>

@endsection
