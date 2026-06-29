<?php

namespace App;

use App\Models\User;
use DB;

class ProfileViewService
{
    public function handle(User $viewer, User $viewed)
    {
        // 1. Проверка: уже смотрел недавно?
        $exists = DB::table('profile_views')
            ->where('viewer_id', $viewer->id)
            ->where('viewed_id', $viewed->id)
            //->where('viewed_at', '>=', now()->subHours(24))
            // 1 минута для теста
            ->where('viewed_at', '>=', now()->subMinutes(1))
            ->exists();

        if ($exists) {
            return;
        }

        // 2. Запись просмотра
        // учитывается IP-адрес смотревшего
        DB::table('profile_views')->updateOrInsert(
            [
                'viewer_id' => $viewer->id,
                'viewed_id' => $viewed->id,
            ],
            [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'viewed_at' => now(),
            ]
        );

        // 3. Увеличиваем счетчик
        $viewed->increment('views_count');
    }
}
