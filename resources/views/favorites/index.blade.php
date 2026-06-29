@extends('layouts.favorites')
@section('content')

    <main class="questionnaires">
        <!-- Панель фильтров -->
        <div class="filters__panel">
            <div>
                <form method="GET">
                    <!-- Фильтры -->
                    <div class="filters">
                        <!-- по полу -->
                        <div class="filter">
                            <label>{{ __('messages.Gender') }}</label>
                            <select name="gender">
                                <option value="">{{ __('messages.Any_male') }}</option>
                                @foreach($genders as $gender)
                                    <option
                                        value="{{ $gender }}"
                                        {{ request('gender') == $gender ? 'selected' : '' }}>
                                        {{ $gender }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- по возрасту -->
                        <div class="filter">
                            <label>{{ __('messages.Age') }}</label>
                            <input
                                type="number"
                                name="age_from"
                                placeholder="{{ __('messages.from') }}"
                                value="{{ request('age_from') }}">
                            <input
                                type="number"
                                name="age_to"
                                placeholder="{{ __('messages.to') }}"
                                value="{{ request('age_to') }}">
                        </div>
                        <!-- по месту проживания -->
                        <div class="filter">
                            <label>{{ __('messages.Place of residence') }}</label>
                            <select name="country">
                                <option value="">{{ __('messages.All Countries') }}</option>
                                @foreach($countries as $country)
                                    <option
                                        value="{{ $country }}"
                                        {{ request('country') == $country ? 'selected' : '' }}>
                                        {{ $country }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="town">
                                <option value="">{{ __('messages.All Towns') }}</option>
                                @foreach($towns as $town)
                                    <option
                                        value="{{ $town }}"
                                        {{ request('town') == $town ? 'selected' : '' }}>
                                        {{ $town }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- по семейному положению -->
                        <div class="filter">
                            <label>{{ __('messages.Marital status') }}</label>
                            <select name="material">
                                <option value="">{{ __('messages.Any_neuter') }}</option>
                                @foreach($materials as $material)
                                    <option
                                        value="{{ $material }}"
                                        {{ request('material') == $material ? 'selected' : '' }}>
                                        {{ $material }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- кнопки фильтров -->
                        <div class="filters__btn">
                            <button
                                type="submit"
                                class="filter__btn"
                                style="width: 100%;"
                            >
                                {{ __('messages.Apply') }}
                            </button>
                        </div>
                        <div class="filters__btn">
                            <a href="{{ route('questionnaires') }}" class="filter__link">
                                {{ __('messages.Reset') }}
                            </a>
                        </div>
                    </div>
                    <!-- конец фильтры -->
                </form>
            </div>
        </div>
        <!-- конец панель фильтры -->
        <!-- Панель анкет -->
        <div class="cards__panel">
            <h5>{{ __('messages.Favorites questionnaires') }}</h5>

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

            @forelse($profiles as $profile)
                @if($profile->is_active == 1)
                    <div class="card">
                        <div class="card__header">
                            <img src="{{ asset('storage/'.$profile->mainPhoto->path) }}"
                                 alt=""
                            >
                        </div>
                        <div class="card__body">
                            <h6 style="text-align: center">{{ $profile->user->name }}</h6>
                            <p style="text-align: center">{{ $profile->country }}, {{ $profile->town }}</p>
                            <a href="{{ route('profile.show', $profile) }}"
                               class="filter__link"
                               style="width: 100%; margin-top: .5rem;"
                            >
                                {{ __('messages.Show') }}
                            </a>
                            <form
                                action="{{ route('favorites.toggle', $profile) }}"
                                method="POST"
                            style="margin-bottom: 0;"
                            >
                                @csrf
                                @php
                                    $isFavorite = auth()->user()
                                        ->favoriteProfiles
                                        ->contains($profile->id);
                                @endphp
                                <button
                                    class="filter__btn"
                                    style="width: 100%; margin-top: .5rem;"
                                >
                                    {{ __('messages.Delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @empty
                <p style="text-align: center; width: 100%">{{ __('messages.There are no favorite profiles') }}</p>
            @endforelse

        </div>
    </main>

@endsection
