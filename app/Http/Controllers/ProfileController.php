<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Notifications\ProfileDeletedNotification;

class ProfileController extends Controller
{
    use AuthorizesRequests;

    /**
     * @param $id
     * @return Factory|\Illuminate\Contracts\View\View|View
     */
    public function show($id)
    {
        $profile = Profile::with(['mainPhoto', 'photos'])->findOrFail($id);
        /*if (auth()->user()->isBlockedWith($profile->user_id)) {
            abort(403, 'Профиль недоступен.');
        }*/
        if (auth()->check() && auth()->user()->isBlockedWith($profile->user_id)) {
            abort(403, 'Профиль недоступен.');
        }
        /* анкету могут смотреть только авторизованные пользователи */
        /*$this->authorize('view', $profile);*/
        $viewer = auth()->user();
        /* считаем количество просмотров анкеты */
        /* учитываем только авторизованных и не себя */
        if ($viewer && $viewer->id !== $profile->user_id) {
            $alreadyViewed = \DB::table('profile_views')
                ->where('viewer_id', $viewer->id)
                ->where('viewed_id', $profile->user_id)
                ->where('viewed_at', '>=', now()->subHours(24)) // окно 24 часа
                ->exists();
            if (!$alreadyViewed) {
                \DB::table('profile_views')->updateOrInsert(
                    [
                        'viewer_id' => $viewer->id,
                        'viewed_id' => $profile->user_id,
                    ],
                    [
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'viewed_at' => now(),
                    ]
                );
                // увеличиваем счетчик
                \DB::table('users')
                    ->where('id', $profile->user_id)
                    ->increment('views_count');
            }
        }

        return view('profile.show', compact('profile'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit($id)
    {
        $profile = Profile::find($id);
        return view('profile.edit', compact('profile'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request, $id)
    {
        /* валидация */
        $request->validate([
            'gender' => 'required|string',
            'reason' => 'string',
            'birth_date' => 'required|date',
            'country' => 'nullable|string',
            'town' => 'nullable|string',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'material' => 'nullable|string',
            'children' => 'nullable|string',
            'language' => 'nullable|string',
            'website' => 'nullable|string',
            'ok' => 'nullable|string',
            'vk' => 'nullable|string',
            'telegram' => 'nullable|string',
        ]);
        /* находим анкету */
        $profile = Profile::with(['user', 'photos'])->findOrFail($id);

        // Проверка на наличие главного фото
        $hasMainPhoto = $profile->photos->contains(function ($photo) {
            return $photo->is_main;
        });
        if (!$hasMainPhoto) {
            return back()->with('error', 'Необходимо выбрать главное фото');
        }

        /* обновляем профиль */
        $profile->update([
            'gender' => $request->gender,
            'reason' => $request->reason,
            'country' => $request->country,
            'town' => $request->town,
            'weight' => $request->weight,
            'height' => $request->height,
            'material' => $request->material,
            'children' => $request->children,
            'language' => $request->language,
            'website' => $request->website,
            'ok' => $request->ok,
            'vk' => $request->vk,
            'telegram' => $request->telegram
        ]);
        /* обновляем пользователя */
        $profile->user->update([
            'birth_date' => $request->birth_date,
        ]);
        /* возвращаемся в анкету */
        return redirect()
            ->route('patient.dashboard')
            ->with('success', 'Анкета обновлена');
    }

    public function resubmit(Profile $profile)
    {
        $this->authorize('resubmit', $profile);
        $profile->update([
            'status' => 'pending',
            'rejection_reason' => null,
        ]);
        return back()->with('success', 'Анкета отправлена на модерацию');
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->profile) {
            $user->profile->photos->each->delete();
            $user->profile->delete();
        }

        try {
            if ($user && !empty($user->email)) {
                $user->notify(new ProfileDeletedNotification());
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email об удалении анкеты', [
                'user_id' => $user?->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Анкета удалена');
    }

    public function hide($profileId)
    {
        $profile = Profile::findOrFail($profileId);
        $profile->update([
            'is_active' => 0,
        ]);
        return back()->with('success', 'Анкета снята с публикации');
    }

    public function publish($profileId)
    {
        $profile = Profile::findOrFail($profileId);
        $profile->update([
            'is_active' => 1,
        ]);
        return back()->with('success', 'Анкета опубликована');
    }

    /* создаем анкету пользователя из его аккаунта */
    public function createForUser(User $user)
    {
        if ($user->profile) {
            return back()->with('error', 'Анкета уже существует');
        }
        try {
            // создаём или получаем профиль
            $profile = $user->profile()->firstOrCreate([], [
                'status' => 'pending',
                'gender' => null,
                'weight' => null,
                'height' => null,
                'children' => null,
                'country' => null,
                'town' => null,
                'material' => null,
                'language' => 'русский',
                'is_active' => false,
                'website' => null,
                'ok' => null,
                'vk' => null,
                'telegram' => null,
            ]);
            // если у анкеты ещё нет фото → создаём дефолтное
            if (!$profile->photos()->where('is_main', true)->exists()) {
                $profile->photos()->create([
                    'path' => 'defaults/avatar.png',
                    'position' => 0,
                    'is_main' => true,
                ]);
            }
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
        }
        return back()->with('success', 'Анкета создана');
    }

}
