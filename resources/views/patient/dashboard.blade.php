@extends('layouts.account')
@section('content')
    <div
        class="account">
        <!-- Контент -->
        <div class="questionnaire__box">
            <div class="questionnaire__caption">
                <h2 class="questionnaire__title">
                    {{ __('messages.Personal account') }}
                </h2>
                <div class="questionnaire__caption__right">
                    <a href="{{ route('support.index') }}"
                       class="questionnaire__caption__link">
                        {{ __('messages.Support') }}
                    </a>
                </div>
            </div>

            {{-- Уведомление --}}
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

                @php
                $user = auth()->user();
                @endphp
            </div>

            <!-- Карточка пользователя -->
            <div class="card">
                <div class="card__header">
                    <h5>{{ __('messages.User ID') }}: {{ $user->id }}</h5>
                </div>
                <div class="card__body">
                        <table style="width: 100%">
                        <tr>
                            <td>{{ __('messages.Name') }}: </td>
                            <td>{{ $user->name ? $user->name : 'не указано'}}</td>
                        </tr>
                        <tr>
                            <td>{{ __('messages.Email') }}: </td>
                            <td>{{ $user->email ? $user->email : 'не указано'}}</td>
                        </tr>
                        <tr>
                            <td>{{ __('messages.Date of registration') }}: </td>
                            <td>{{ $user->created_at ? $user->created_at : 'не указано'}}</td>
                        </tr>
                    </table>

                    <!-- Кнопки -->
                    <div class="buttons__box__account">
                        <div class="buttons__box_left">
                            <!-- Редактирование аккаунта -->
                            <a href="{{ route('account.edit') }}">
                                {{ __('messages.Change') }}
                            </a>
                        </div>
                        <div class="buttons__box_right">
                            <!-- Удаление аккаунта -->
                            <form method="POST" action="{{ route('account.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn__danger"
                                        onclick="return confirm('Удалить аккаунт безвозвратно? Будут удалены аккаунт, анкета и фотографии.')">
                                    {{ __('messages.Delete account') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--конец карточка пользователя -->

            @if($profile)

            <!-- Анкета -->
            <div class="card">
                <div class="card__header">
                    <h5>{{ __('messages.Questionnaire ID') }}: {{ $profile->id }}</h5>
                    <p>{{ __('messages.Number of views by authorized users') }}: {{ $profile->user->views_count }}</p>
                </div>
                <div class="card__body">
                    <!-- Фотографии -->
                    <div class="card__photos__box">
                        <!-- Главное -->
                        <div class="card__photo__main">
                            @if($profile->mainPhoto)
                                <img
                                    src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                    alt=""
                                    class="open-photo"
                                    data-src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                >
                            @endif
                        </div>
                        <!-- Остальные-->
                        <div class="card__photos">
                            @foreach($profile->photos->where('is_main', false) as $photo)
                                <span class="card__photo">
                                    <img
                                        src="{{ asset('storage/'.$photo->path) }}"
                                        alt=""
                                        class="open-photo"
                                        data-src="{{ asset('storage/'.$photo->path) }}"
                                    >
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <!-- Данные -->
                    <div class="card__content__box">
                        <h4>{{ $profile->user->name }}</h4>
                        <table>
                            <tr>
                                <td>{{ __('messages.Age') }}: </td>
                                <td>
                                    {{ $profile->user->birth_date ? \Carbon\Carbon::parse($profile->user->birth_date)->age : 'не указан' }}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Country') }}: </td>
                                <td>
                                    {{ $profile->country ? $profile->country : 'не указана'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Town') }}: </td>
                                <td>
                                    {{ $profile->town ? $profile->town : 'не указан'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Height') }}: </td>
                                <td>
                                    {{ $profile->height ? $profile->height : 'не указан'}} см.
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Weight') }}: </td>
                                <td>
                                    {{ $profile->weight ? $profile->weight : 'не указан'}} кг.
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Material') }}: </td>
                                <td>
                                    {{ $profile->material ? $profile->material : 'не указано'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Children') }}: </td>
                                <td>
                                    {{ $profile->children ? $profile->children : 'не указано'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Native language') }}: </td>
                                <td>
                                    {{ $profile->language ? $profile->language : 'не указан'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Purpose of meeting') }}: </td>
                                <td>
                                    {{ $profile->reason ? $profile->reason : 'не указана'}}
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Date of create') }}: </td>
                                <td>
                                    {{ $profile->created_at ? $profile->created_at : 'не указана'}}
                                </td>
                            </tr>
                            <tr style="width: 100%;">
                                <td class="socials">
                                    @if($profile->website !== null)
                                        <a href="{{ $profile->website ? $profile->website : null}}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/website.png') }}" alt=""
                                            >
                                        </a>
                                    @endif
                                    @if($profile->ok !== null)
                                        <a href="{{ $profile->ok ? $profile->ok : null}}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/ok.png') }}" alt=""
                                            >
                                        </a>
                                    @endif
                                    @if($profile->vk !== null)
                                        <a href="{{ $profile->vk ? $profile->vk : null}}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/vk.png') }}" alt=""
                                            >
                                        </a>
                                    @endif
                                    @if($profile->telegram !== null)
                                        <a href="{{ $profile->telegram ? $profile->telegram : null}}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/telegram.png') }}"
                                                 alt=""
                                            >
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        </table>
                        <table>
                            <tr>
                                <td>{{ __('messages.Status') }}: </td>
                                <td>
                                    @if($profile->status === 'pending')
                                        <span style="color: orange;">
                                            {{ __('messages.Under moderation') }}
                                        </span>
                                    @elseif($profile->status === 'approved')
                                        <span style="color: green">
                                            {{ __('messages.Approved') }}
                                        </span>
                                    @else
                                        <span style="color: red;">
                                            {{ __('messages.Rejected') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Visibility') }}: </td>
                                <td>
                                    @if($profile->is_active === 1)
                                        <span style="color: green">
                                            {{ __('messages.Published') }}
                                        </span>
                                    @else
                                        <span style="color: red">
                                            {{ __('messages.Not published') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>{{ __('messages.Blocking') }}: </td>
                                <td>
                                    @if($profile->user->is_blocked !== 1)
                                        <span style="color: green;">
                                            {{ __('messages.No blocking') }}
                                        </span>
                                    @else
                                        <span style="color: red">
                                            {{ __('messages.Blocked') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        </table>
                    </div>
                    <!-- конец данные -->

                    <!-- Message box -->
                    <div class="message__box">
                        @if($profile->status === 'rejected')
                            <div class="alert alert__danger mt-2" role="alert">
                                {{ __('messages.The application was rejected due to') }}: {{ $profile->rejection_reason }}
                            </div>
                        @endif
                        @if(auth()->user()->is_blocked == 1)
                            <div class="w-100 mt-2">
                                @auth
                                    @foreach(auth()->user()->unreadNotifications as $notification)
                                        <div class="alert alert-warning alert__danger">
                                            {{ $notification->data['message'] }}
                                        </div>
                                    @endforeach
                                @endauth
                            </div>
                        @endif
                    </div>

                    <!-- Кнопки -->
                    <div class="buttons__box__account">
                        <div class="buttons__box_left">
                            <a href="{{ route('profile.edit', $profile->id) }}"
                            >
                                {{ __('messages.Change') }}
                            </a>

                            @if(auth()->user()->is_blocked !== 1)

                            @if($profile->is_active == 1 && $profile->status !== 'pending')
                                <a href="{{ route('profile.hide', $profile->id) }}"
                                   class="btn btn-danger">
                                    {{ __('messages.Hide') }}
                                </a>
                            @endif
                            @if($profile->is_active == 0 && $profile->status !== 'pending' && $profile->status !== 'rejected')
                                <a href="{{ route('profile.publish', $profile->id) }}"
                                   class="btn btn-success">
                                    {{ __('messages.Publish') }}
                                </a>
                            @endif

                        @endif
                            @if($profile->status == 'rejected')

                                <form method="POST"
                                      action="{{ route('profile.resubmit', $profile) }}">
                                    @csrf
                                    <button class="btn btn-primary">
                                        {{ __('messages.For moderation') }}
                                    </button>
                                </form>

                        @endif
                        </div>
                        <div class="buttons__box_right">
                            <a href="{{ route('blacklist.index', $profile->id) }}"
                               class="btn btn__danger">
                                {{ __('messages.Black List') }}
                            </a>
                            <form method="POST" action="{{ route('profile.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn__danger" style="margin-left: 1rem;"
                                        onclick="return confirm('Удалить анкету? Все фото будут удалены.')">
                                    {{ __('messages.Delete Questionnaire') }}
                                </button>
                            </form>
                        </div>
                    </div>
                    <!-- конец кнопки -->
                </div>
                <!-- конец card-body -->
            </div>
            <!-- конец анкета -->
            @else
                {{-- Нет анкеты --}}
                <div class="card">
                    <div class="buttons__box__account">
                        <div class="buttons__box_left">
                            <form
                                method="POST"
                                action="{{ route('profiles.createForUser', $user) }}">
                                @csrf
                                <button
                                    class="btn btn-success"
                                    onclick="return confirm('Создать анкету?')"
                                >
                                    {{ __('messages.Create Questionnaire') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <!-- конец контент -->
    </div>

    @if(auth()->user()->is_blocked !== 1)
    <div class="wrapper">
    @if(isset($conversations) && $conversations->count())
        <div class="card">
            <div class="card__header" style="background-color: lightgrey;">
                <h5>{{ __('messages.My dialogues') }}</h5>
            </div>
            <div class="card__body__dialog">
                @foreach($conversations as $conversation)
                    @php
                        $otherUser = $conversation->getOtherUser(auth()->id());
                        $lastMessage = $conversation->messages->first();
                    @endphp
                    <div class="account__dialog__box">
                        <!-- Пользователь -->
                        <div class="account__dialog__name">
                            <strong>{{ __('messages.Conversation with') }} {{ $otherUser->name }}:</strong>
                            @if($conversation->unread_count > 0)
                                <span class="unread__count">
                                    {{ $conversation->unread_count }}
                                </span>
                            @endif
                            <br>
                            @php
                                $isMine = $lastMessage && $lastMessage->sender_id == auth()->id();
                                $isUnread = $conversation->unread_count > 0;
                            @endphp
                            @if($lastMessage)
                                <small style="font-weight: {{ $isUnread ? 'bold' : 'normal' }};">
                                    {{ $lastMessage->created_at->format('H:i') }}
                                    {{ $isMine ? __('messages.You').':' : $otherUser->name . ': ' }}
                                    {{ Str::limit($lastMessage->body, 50) }}
                                </small>
                            @else
                                <small>Нет сообщений</small>
                            @endif
                        </div>
                        <!-- Дата + кнопка -->
                        <div class="account__dialog__btn">
                            @if($lastMessage)
                                <div class="account__dialog__start">
                                    {{ __('messages.Started') }}: {{ $lastMessage->created_at->format('d.m H:i') }}
                                </div>
                            @endif
                            <a href="{{ route('messages.show', $conversation) }}"
                            >
                                {{ __('messages.Open') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    </div>
    @endif

@endsection
