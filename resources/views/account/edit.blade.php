@extends('layouts.account')
@section('content')

    <div class="account">
        <!-- Контент -->
        <div class="questionnaire__box">
            <h2 class="questionnaire__title">Редактирование</h2>
        </div>

        {{-- Уведомления --}}
        <div style="width: 75%; margin: 0 auto;">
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
        </div>

        <!-- Карточка пользователя -->
        <div class="card">
            <div class="card__header">
                <h5>ID пользователя: {{ $user->id }}</h5>
            </div>

            <div class="card__body">
                <form
                    method="POST"
                    action="{{ route('account.update') }}"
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
                                    value="{{ old('name', $user->name) }}"
                                >
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Email: </td>
                            <td class="td__66">
                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                >
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Новый пароль: </td>
                            <td class="td__66">
                                <input
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                ><br>
                                <small style="font-size: .8rem">Оставьте пустым, если пароль менять не нужно</small>
                            </td>
                        </tr>
                        <tr>
                            <td class="td__33">Повтор пароля: </td>
                            <td class="td__66">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                ><br>
                                <small style="font-size: .8rem">Оставьте пустым, если пароль менять не нужно</small>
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
                        <a href="{{ route('patient.dashboard') }}"
                           type="button"
                        >
                            Отмена
                        </a>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection
