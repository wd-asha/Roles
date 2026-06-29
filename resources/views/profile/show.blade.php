@extends('layouts.questionnaire')
@section('content')

    <div class="questionnaire">
        @if($profile)
            <!-- Анкета -->
            <div class="card">

                {{-- Уведомление --}}
                @if(session('success'))
                    <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:5px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('success'))
                    <script>
                        $('#reportModal').modal('hide');
                    </script>
                @endif
                @if(session('error'))
                    <div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:15px; border-radius:5px;">
                        {{ session('error') }}
                    </div>
                @endif

                @if($profile->is_active !== 0)

                    <div class="card__header">
                        <h5>ID {{ __('messages.Questionnaire') }}: {{ $profile->id }}</h5>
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
                                        class="w-100 open-photo"
                                        data-src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                        style="cursor:pointer;">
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
                                            data-src="{{ asset('storage/'.$photo->path) }}">
                                    </span>
                              @endforeach
                            </div>
                        </div>
                        <!-- Данные -->
                        <div class="card__content__box">
                            <h4>{{ $profile->user->name }}</h4>
                            <table>
                                <tbody>
                                <tr>
                                    <td>
                                        {{ __('messages.Age') }}: </td>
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
                                <tr style="width: 100%;">
                                    <td class="socials">
                                    @if($profile->website !== null)
                                        <a href="{{ $profile->website }}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/website.png') }}" alt=""
                                            >
                                        </a>
                                    @endif
                                    @if($profile->ok !== null)
                                        <a href="{{ $profile->ok }}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/ok.png') }}" alt="">
                                        </a>
                                    @endif
                                    @if($profile->vk !== null)
                                        <a href="{{ $profile->vk }}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/vk.png') }}" alt="">
                                        </a>
                                    @endif
                                    @if($profile->telegram !== null)
                                        <a href="{{ $profile->telegram }}"
                                           target="_blank"
                                        >
                                            <img src="{{ asset('icons/telegram.png') }}" alt="">
                                        </a>
                                    @endif
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- конец данные -->
                    </div>
                    <!-- конец card-body -->
                    @auth
                    @php
                        $conversation = \App\Models\Conversation::where(function ($q) use ($profile) {
                            $q->where('user_one_id', auth()->id())
                              ->where('user_two_id', $profile->user_id);
                        })->orWhere(function ($q) use ($profile) {
                            $q->where('user_one_id', $profile->user_id)
                              ->where('user_two_id', auth()->id());
                        })->first();
                    @endphp

                    <!-- Анкету смотрит не владелец -->
                    @if($profile->user_id !== auth()->user()->id && auth()->user()->is_blocked !== 1)
                        <!-- Кнопки -->
                        <div class="buttons__box">
                            <div class="buttons__box_left">
                                @if($conversation)
                                    <a href="{{ route('messages.show', $conversation) }}">
                                        {{ __('messages.Message history') }}
                                    </a>
                                @else
                                    <a href="{{ route('messages.start', $profile->user_id) }}">
                                        {{ __('messages.Write a message') }}
                                    </a>
                                @endif
                                    <form action="{{ route('favorites.toggle', $profile) }}" method="POST">
                                        @csrf
                                        @php
                                            $isFavorite = auth()->user()
                                                ->favoriteProfiles
                                                ->contains($profile->id);
                                        @endphp
                                        <button class="btn {{ $isFavorite ? 'btn-secondary' : 'btn-success' }}">
                                            {{ $isFavorite ? __('messages.Remove from favorites') : __('messages.Add to favorites') }}
                                        </button>
                                    </form>
                            </div>
                            <div class="buttons__box_right">
                                <a href="#"
                                   class="btn__danger"
                                   data-bs-toggle="modal"
                                   data-bs-target="#reportModal"
                                >
                                    {{ __('messages.Complain') }}
                                </a>

                                @if(!auth()->user()->hasBlocked($profile->user_id))
                                    <form method="POST"
                                          action="{{ route('users.block', $profile->user_id) }}"
                                          onsubmit="return confirm('Вы уверены, что хотите заблокировать этого пользователя? После блокировки анкета будет скрыта, а переписка станет недоступной')">
                                        @csrf
                                        <button type="submit" class="btn btn__danger ml-2">
                                            Заблокировать
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('users.unblock', $profile->user_id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-secondary ml-2">
                                            Разблокировать
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </div>
                        <!-- конец кнопки-->
                    @endif
                @endauth

                @else
                    <p style="padding: 1rem 1rem 0 1rem">Пользователь скрыл свою анкету</p>
                @endif
            </div>
            <!-- конец анкета -->
        @endif
    </div>

    <div class="modal fade" id="photoModal" tabindex="-1" style="background-color: rgba(0,0,0,.7);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 position-relative">
                <!-- Крестик -->
                <button type="button"
                        class="btn-close btn-danger position-absolute"
                        style="
                            top: 5px;
                            right: 5px;
                            z-index: 10;
                            border:none;
                            transition: .5s;
                            padding: .2rem .66rem;
                            border-radius: 50%;"
                        data-bs-dismiss="modal"
                        aria-label="Close">x</button>
                <div class="modal-body text-center p-0">
                    <img id="modalImage" src="" class="img-fluid rounded" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('reports.store', $profile) }}" method="POST">
                    @csrf
                    <div class="modal__header">
                        <h5 class="modal__title">Жалоба на пользователя</h5>
                        <!-- Крестик -->
                        <button type="button"
                                class="btn-close btn-danger position-absolute"
                                style="
                            top: 5px;
                            right: 5px;
                            z-index: 10;
                            border:none;
                            transition: .5s;
                            padding: .2rem .66rem;
                            border-radius: 50%;"
                                data-bs-dismiss="modal"
                                aria-label="Close">x</button>
                    </div>
                    <div class="modal__body">
                        <p>
                            Вы жалуетесь на пользователя:
                            <strong>{{ $profile->user->name }}</strong>
                        </p>
                        <div class="form-group">
                            <div>
                                <label><input type="radio" name="reason" value="Неприличные фото"> Неприличные фото</label>
                            </div>
                            <div>
                                <label><input type="radio" name="reason" value="Оскорбления"> Оскорбления</label>
                            </div>
                            <div>
                                <label><input type="radio" name="reason" value="Спам"> Спам</label>
                            </div>
                            <div>
                                <label><input type="radio" name="reason" value="Другое"> Другое</label>
                            </div>
                            <textarea
                                name="reason_custom"
                                class="reason_custom"
                                ></textarea>
                        </div>
                        <button type="submit" class="btn__report">
                            Отправить жалобу
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = new bootstrap.Modal(document.getElementById('photoModal'));
            const modalImg = document.getElementById('modalImage');

            document.querySelectorAll('.open-photo').forEach(img => {
                img.addEventListener('click', function () {
                    modalImg.src = this.dataset.src;
                    modal.show();
                });
            });
        });
    </script>



@endsection
