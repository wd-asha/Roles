@extends('layouts.questionnaires')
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
                            <!-- кнопки фильтров -->
                            <div class="filters__btn">
                                <button
                                    type="submit"
                                    class="filter__btn"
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
                <h5>{{ __('messages.New Questionnaires') }}</h5>
                @if($profiles->count())
                    {{-- можно так
                   @forelse($profiles as $profile)
                   тогда $if не нужен --}}
                    @foreach($profiles as $profile)
                        @if($profile->is_active !== 0 && $profile->user->is_blocked !== 1)
                        <!-- Анкета -->
                        <a href="{{ route('profile.show', $profile->id) }}" class="card">
                            <div class="card__header">
                                <img src="{{ asset('storage/' . $profile->mainPhoto->path) }}" alt="">
                            </div>
                            <div class="card__body">
                                    <h6>{{ $profile->user->name }}</h6>
                                    <p>{{ __('messages.Age') }}: {{ $profile->user->birth_date ? \Carbon\Carbon::parse($profile->user->birth_date)->age : 'не указан' }}</p>
                                    <p>{{ __('messages.Country') }}: {{ $profile->country ? $profile->country : 'не указана' }}</p>
                                    <p>{{ __('messages.Town') }}: {{ $profile->town ? $profile->town : 'не указан'}}</p>
                            </div>
                        </a>
                        <!-- конец анкета -->
                        @endif
                    @endforeach
                <!--Пагинация-->
                <div class="d-flex justify-content-center" style="width: 100%;">
                    {{ $profiles->links() }}
                </div>
                @else
                    <p style="width:100%; text-align: center;">{{ __('messages.There are no approved applications') }}</p>
                @endif
            </div>
        </main>
@endsection
