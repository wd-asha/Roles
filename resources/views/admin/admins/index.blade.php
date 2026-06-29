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
                <h4>Администраторы</h4>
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

            <a href="{{ route('admin.admin.create') }}"
               class="btn btn-primary btn-sm mb-4">
                + Новый
            </a>

            {{-- Таблица --}}
            <table class="table table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Имя</th>
                    <th>Создан</th>
                    <th></th>
                </tr>
                </thead>

                <tbody>
                @forelse($admins as $admin)
                    <tr>
                        <td>{{ $admin->id }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('admin.admin.edit', $admin->id) }}"
                               class="btn btn-primary btn-sm mr-2">
                                Изменить
                            </a>
                            @if($admin->id !== auth()->user()->id)
                                <form action="{{ route('admin.admin.destroy', $admin->id) }}"
                                      method="POST"
                                      style="display:inline-block">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Удалить аккаунт?')">
                                        Удалить
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">Нет администраторов</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <form action="{{--{{ route('admin.site.close') }}--}}"
                  method="POST"
                  style="display:inline-block">
                @csrf
                <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Закрыть сайт на технические работы?')">
                    Закрыть сайт
                </button>
            </form>
        </div>
        <!-- end panel -->
    </div>
@endsection

