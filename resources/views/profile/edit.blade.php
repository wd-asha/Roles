@extends('layouts.account')
@section('content')

    <div class="account">
        <!-- Контент -->
        <div class="questionnaire__box">
            <h2 class="questionnaire__title">{{ __('messages.Editing') }}</h2>
        </div>

        <div style="width: 75%; margin: 0 auto;">
            {{-- Уведомления --}}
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
                <h5>{{ __('messages.User ID') }}: {{ $profile->user->id }}</h5>
            </div>
            <div class="card__body">
                <table style="width: 100%">
                    <tr>
                        <td>{{ __('messages.Name') }}: </td>
                        <td>
                            {{ $profile->user->name ? $profile->user->name : 'не указано'}}
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('messages.Email') }}: </td>
                        <td>
                            {{ $profile->user->email ? $profile->user->email : 'не указано'}}
                        </td>
                    </tr>
                    <tr>
                        <td>{{ __('messages.Date of registration') }}: </td>
                        <td>
                            {{ $profile->user->created_at ? $profile->user->created_at : 'не указано'}}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <!--конец карточка пользователя -->
        <!-- Анкета -->
        <div class="card">
            <div class="card__header">
                <h5>{{ __('messages.Questionnaire ID') }}: {{ $profile->id }}</h5>
            </div>
            <div class="card__body">
                <div class="card__photos">
                    @foreach($profile->photos as $photo)
                        <div class="card__photo__edit">
                            <img src="{{ asset('storage/'.$photo->path) }}" alt="">
                            <!-- Делаем фото главным -->
                            @if(!$photo->is_main)
                                <form action="{{ route('photos.setMain', $photo) }}"
                                      method="POST"
                                >
                                      @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-info">
                                        {{ __('messages.Make main') }}
                                    </button>
                                </form>
                            @else
                                <span class="btn__main">
                                    {{ __('messages.Main') }}
                                </span>
                            @endif
                            {{-- Удаление фото --}}
                            <form action="{{ route('photos.destroy', $photo) }}"
                                  method="POST"
                                  style="position: absolute; top: 5px; right: 5px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn__close"
                                        onclick="return confirm('Удалить фото?')">
                                    <span>×</span>
                                </button>
                            </form>
                            {{-- коней удаление фото --}}
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="card__body">
                {{-- Добавление фото --}}
                <div class="add__photos__box">
                    <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div>
                            <label for="formFileMultiple">
                                {{ __('messages.Add a photo') }}:<br>
                            </label>
                            <input type="file"
                                   name="photos[]"
                                   accept="image/*"
                                   id="formFileMultiple"
                                   class="add__photos__input"
                            >
                        </div>
                        <button type="submit" class="btn__submit">
                            {{ __('messages.Upload the selected file') }}
                        </button>
                    </form>
                    <p class="photo__desc">{{ __('messages.Please choose photos that clearly show your face') }}.</p>
                    <p class="photo__desc">Не загружайте групповые фотографии, фотографии природы, животных, на которых нет вас.</p>
                    <p class="photo__desc">Запрещается загрузка чужих, а также эротических фотографий.</p>
                    <p class="photo__desc">Только после загрузки всех фотографий назначьте одну из них главной.</p>
                    <p class="photo__desc">Допустимое число фотографий от 1 до 5.</p>
                    <p class="photo__desc">Рекомендуемый размер изображений от 275 х 275 px.</p>
                </div>
                <!-- конец добавление фото-->

                    <form
                        method="POST"
                        action="{{ route('profile.update', $profile->id) }}"
                        style="width: 100%"
                    >
                        @csrf
                        <table style="width: 100%">
                            <tr>
                                <td class="td__33">{{ __('messages.Gender') }}:</td>
                                <td class="td__66">
                                    <select name="gender" class="custom-select">
                                        <option value="мужской" @selected($profile->gender == 'мужской')>{{ __('messages.Male') }}</option>
                                        <option value="женский" @selected($profile->gender == 'женский')>{{ __('messages.Female') }}</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Date of birth') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="date"
                                        name="birth_date"
                                        value="{{ $profile->user->birth_date }}">
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Height') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="number"
                                        name="height"
                                        value="{{ $profile->height }}">
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Weight') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="number"
                                        name="weight"
                                        value="{{ $profile->weight }}">
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Purpose of meeting') }}:</td>
                                <td class="td__66">
                                    <select name="reason" class="custom-select">
                                        <option value="Серьезные отношения и создание семьи: Поиск постоянного партнера, супруга/супруги для долгосрочного союза" @selected($profile->reason == 'Серьезные отношения и создание семьи: Поиск постоянного партнера, супруга/супруги для долгосрочного союза')>Серьезные отношения и создание семьи: Поиск постоянного партнера, супруга/супруги для долгосрочного союза</option>
                                        <option value="Романтические отношения без обязательств: Поиск партнера для свиданий, приятного времяпрепровождения без планов на свадьбу" @selected($profile->reason == 'Романтические отношения без обязательств: Поиск партнера для свиданий, приятного времяпрепровождения без планов на свадьбу')>Романтические отношения без обязательств: Поиск партнера для свиданий, приятного времяпрепровождения без планов на свадьбу</option>
                                        <option value="Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений (one night stand, друзья с привилегиями)" @selected($profile->reason == 'Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений (one night stand, друзья с привилегиями)')>Секс и интимные встречи: Поиск партнера исключительно для сексуальных отношений (one night stand, друзья с привилегиями)</option>
                                        <option value="Дружба и общение: Поиск людей для общения, обмена опытом, совместного хобби, преодоления одиночества" @selected($profile->reason == 'Дружба и общение: Поиск людей для общения, обмена опытом, совместного хобби, преодоления одиночества')>Дружба и общение: Поиск людей для общения, обмена опытом, совместного хобби, преодоления одиночества</option>
                                        <option value="Виртуальное общение: Переписка без цели реальной встречи" @selected($profile->reason == 'Виртуальное общение: Переписка без цели реальной встречи')>Виртуальное общение: Переписка без цели реальной встречи</option>
                                        <option value="Поиск спонсора/содержания: Поиск «папиков» или финансовой поддержки" @selected($profile->reason == 'Поиск спонсора/содержания: Поиск «папиков» или финансовой поддержки')>Поиск спонсора/содержания: Поиск «папиков» или финансовой поддержки</option>
                                        <option value="Развлечение и поднятие самооценки: Получение внимания, лайков, комплиментов для уверенности в себе" @selected($profile->reason == 'Развлечение и поднятие самооценки: Получение внимания, лайков, комплиментов для уверенности в себе')>Развлечение и поднятие самооценки: Получение внимания, лайков, комплиментов для уверенности в себе</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Material') }}:</td>
                                <td class="td__66">
                                    <!-- список возможных значений -->
                                    @php
                                        $materialOptions = [
                                            'холост/холостая',
                                            'женат/замужем',
                                            'разведен/разведена',
                                        ];
                                        $selectedMaterial = old('material', $profile->material);
                                    @endphp
                                    <select name="material" class="custom-select">
                                        <!-- значения в поле нет -->
                                        <option value="" @selected(empty($selectedMaterial))>
                                            не указано
                                        </option>
                                        <!-- формируем список -->
                                        @foreach($materialOptions as $value)
                                            <option value="{{ $value }}" @selected($selectedMaterial === $value)>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Children') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="children"
                                        value="{{ $profile->children ? $profile->children : 'не указано' }}"
                                    >
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Country') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="country"

                                        value="{{ $profile->country ? $profile->country : 'не указана' }}"
                                    >
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Town') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="town"

                                        value="{{ $profile->town ? $profile->town : 'не указан' }}"
                                    >
                                </td>
                            </tr>
                            <tr>
                                <td class="td__33">{{ __('messages.Native language') }}:</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="language"
                                        value="{{ $profile->language ? $profile->language : 'не указан' }}"
                                    >
                                </td>
                            </tr>
                        </table>

                        <table style="width: 100%; margin: .5rem 0;">
                            <!-- Website link -->
                            <tr>
                                <td class="td__33">Website</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="website"
                                        value="{{ $profile->website ? $profile->website : null }}"
                                    >
                                </td>
                            </tr>
                            <!-- OK link -->
                            <tr>
                                <td class="td__33">ОК</td>
                                <td CLASS="td__66">
                                    <input
                                        type="text"
                                        name="ok"
                                        value="{{ $profile->ok ? $profile->ok : null }}"
                                    >
                                </td>
                            </tr>
                            <!-- VK link -->
                            <tr>
                                <td class="td__33">ВКонтакте</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="vk"
                                        value="{{ $profile->vk ? $profile->vk : null }}"
                                    >
                                </td>
                            </tr>
                            <!-- Telegram link -->
                            <tr>
                                <td class="td__33">Telegram</td>
                                <td class="td__66">
                                    <input
                                        type="text"
                                        name="telegram"
                                        value="{{ $profile->telegram ? $profile->telegram : null }}"
                                    >
                                </td>
                            </tr>
                        </table>

                        <table style="width: 100%;">
                            <tr>
                                <td class="td__33">{{ __('messages.Status') }}:</td>
                                <td class="td__66">
                                    @if($profile->status === 'pending')
                                        <span style="color: orange;">
                                            {{ __('messages.Under moderation') }}
                                        </span>
                                    @elseif($profile->status === 'approved')
                                        <span style="color: green;">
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
                                <td class="td__33">{{ __('messages.Visibility') }}:</td>
                                <td class="td__66">
                                    @if($profile->is_active === 1)
                                        <span style="color: green;">
                                            {{ __('messages.Published') }}
                                        </span>
                                    @else
                                        <span style="color: orange;">
                                            {{ __('messages.Not published') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        @if($profile->status === 'rejected')
                            <div class="alert alert__danger mb-4">
                                {{ __('messages.The application was rejected due to') }}: {{ $profile->rejection_reason }}
                            </div>
                        @endif

                        <div class="buttons__box__account">
                            <div class="buttons__box_left">
                                <button
                                    type="submit"
                                    class="btn"
                                >
                                    {{ __('messages.Save') }}
                                </button>
                                <a href="{{ route('patient.dashboard') }}"
                                   type="button"
                                >
                                    {{ __('messages.Cancel') }}
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
        <!-- конец анкета-->

@endsection
