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
               class="btn btn-success mb-2"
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
                <h4>Жалобы</h4>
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
            <!-- Фильтр -->
                <form method="GET"
                      class="panel__filter"
                >
                    <div class="d-flex justify-content-between">
                        <select
                            name="status"
                            class="form-control mr-2"
                        >
                            <option value="">Все</option>
                            <option value="pending" @selected(request('status')=='pending')>Новые</option>
                            <option value="reviewed" @selected(request('status')=='reviewed')>Рассмотренные</option>
                            <option value="rejected" @selected(request('status')=='rejected')>Отклоненные</option>
                        </select>
                        <button
                            class="btn btn-primary btn-sm"
                        >
                            Фильтр
                        </button>
                        <a href="{{ route('admin.reports') }}"
                           class="btn btn-secondary btn-sm ml-2"
                        >
                            Сброс
                        </a>
                    </div>
                </form>
            </div>

            {{-- Таблица --}}
            <table class="table table-hover">
                <thead style="background:#f5f5f5;">
                <tr>
                    <th>ID</th>
                    <th>От кого</th>
                    <th>На кого</th>
                    <th></th>
                    <th>Причина</th>
                    <th>Статус</th>
                    <th>Создана</th>
                    <th>Отработано</th>
                </tr>
                </thead>
                <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>
                            {{ $report->reporter?->name ?? '—' }}
                            <br>
                            <small>ID: {{ $report->reporter_id }}</small>
                        </td>
                        <td>
                            {{ $report->reportedUser?->name ?? '—' }}
                            <br>
                            <small>ID: {{ $report->reported_user_id }}</small>
                        </td>
                        <td class="td__link">
                            @if($report->profile)
                                <a href="{{ route('profile.show', $report->profile->id) }}" target="_blank">
                                    Анкета
                                    <br>
                                    ID: {{ $report->profile->id }}
                                </a>
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $report->reason }}</td>
                        <td>
                            @if($report->status === 'pending')
                                <span style="color:red; font-size: .9rem">Новая</span>
                            @elseif($report->status === 'reviewed')
                                <span style="color:darkgreen; font-size: .9rem">Рассмотрена</span>
                            @elseif($report->status === 'rejected')
                                <span style="color:black; font-size: .9rem">Отклонена</span>
                            @endif
                        </td>
                        <td>{{ $report->created_at->format('d.m.Y') }}</td>
                        <td>
                            @if($report->status === 'pending')
                                <form action="{{ route('admin.reports.review', $report) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button
                                        class="btn btn-sm btn-danger mb-2"
                                        onclick="return confirm('Подтвердить нарушение?')"
                                    >
                                        Рассмотреть
                                    </button>
                                </form><br>
                                <form action="{{ route('admin.reports.reject', $report) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button
                                        class="btn btn-sm btn-success"
                                        onclick="return confirm('Отклонить жалобу?')"
                                    >
                                        Отклонить
                                    </button>
                                </form>
                            @else
                                {{ $report->created_at->format('d.m.Y') }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">Нет жалоб</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt-3">
                {{ $reports->links() }}
            </div>
        </div>
        <!-- end panel -->
    </div>
@endsection
