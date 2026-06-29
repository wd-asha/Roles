@extends('layouts.favorites')
@section('content')

    <main class="questionnaires">
        <!-- Панель анкет -->
        <div class="cards__panel" style="margin: 4rem auto;">
            <h5>{{ __('messages.Blocked questionnaires') }}</h5>

            {{-- Уведомления --}}
            <div style="width: 100%;">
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
                            <form method="POST" action="{{ route('users.unblock', $profile->user_id) }}" style="margin-bottom: .33rem;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn filter__btn" style="width: 100%; margin-top: .5rem;">
                                    Разблокировать
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @empty
                <p style="text-align: center; width: 100%; padding: 2rem 0;">{{ __('messages.There are no blocked profiles') }}</p>
            @endforelse

        </div>
    </main>

@endsection
