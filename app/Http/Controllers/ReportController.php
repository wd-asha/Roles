<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Profile $profile)
    {
        $user = auth()->user();

        if ($user->id === $profile->user_id) {
            return back()->with('error', 'Нельзя пожаловаться на самого себя');
        }

        // проверка на повторную жалобу за сутки
        $exists = Report::where('reporter_id', $user->id)
            ->where('reported_user_id', $profile->user_id)
            ->whereDate('created_at', today())
            ->exists();

        if ($exists) {
            return back()->with('error', 'Вы уже отправляли жалобу сегодня');
        }

        request()->validate([
            'reason' => 'required|string',
            'reason_custom' => 'nullable|string|min:3|max:1000',
        ]);
        // формируем итоговую причину
        $reason = request('reason') === 'Другое'
            ? request('reason_custom')
            : request('reason');

        // защита от пустого "Другое"
        if (!$reason) {
            return back()->with('error', 'Укажите причину жалобы');
        }

        // Сохраняем жалобу
        Report::create([
            'reporter_id' => $user->id,
            'reported_user_id' => $profile->user_id,
            'profile_id' => $profile->id,
            'reason' => $reason,
        ]);

        return back()->with('success', 'Жалоба отправлена администратору');
    }
}
