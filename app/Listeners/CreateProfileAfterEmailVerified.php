<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Verified;
use Illuminate\Database\QueryException;
use App\Models\Photo;

class CreateProfileAfterEmailVerified
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        try {
            // создаём или получаем профиль
            $profile = $user->profile()->firstOrCreate([], [
                'status' => 'pending',
                'gender' => null,
                'weight' => null,
                'height' => null,
                'children' => null,
                'material' => null,
                'country' => null,
                'town' => null,
                'website' => null,
                'ok' => null,
                'vk' => null,
                'telegram' => null,
                'language' => 'русский',
                'is_active' => false,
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
    }
}
