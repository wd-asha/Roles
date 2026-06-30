<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\SupportMessage;
use App\Notifications\ReportStatusNotification;
use App\Notifications\StatusChangedNotification;
use App\Notifications\UserBlockedNotification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\User;

class AdminProfileController extends Controller
{
    public function index(Request $request)
    {
        $query = Profile::with(['user', 'photos']);

        // фильтр по статусу
        if ($request->status) {
            $query->where('status', $request->status);
        }

        /* Реализация поиска */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $profiles = $query->latest()->paginate(5);

        $usersCount = User::where('role', 'patient')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $blockedCount = User::where('is_blocked', 1)->count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        return view('admin.profiles.index',
            compact(
                'profiles',
                'usersCount',
                'pendingCount',
                'profilesCount',
                'rejectedCount',
                'reportsCount',
                'reportsPendingCount',
                'reportsRejectedCount',
                'unreadSupportCount',
                'usersNotProfile',
                'blockedCount',
            )
        );
    }

    public function show(Profile $profile)
    {
        $usersCount = User::where('role', 'patient')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $profile->load(['user', 'photos']);
        $blockedCount = User::where('is_blocked', 1)->count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        return view('admin.profiles.show',
            compact(
                'profile',
                'usersCount',
                'pendingCount',
                'profilesCount',
                'rejectedCount',
                'unreadSupportCount',
                'blockedCount',
                'reportsPendingCount'
            )
        );
    }


    /* Одобрение анкеты при модерации */
    public function approve(Profile $profile)
    {
        $profile->update([
            'status' => 'approved',
            'is_active' => true,
        ]);

        try {
            if ($profile->user?->email) {
                $profile->user->notify(
                    new StatusChangedNotification('approved')
                );
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email пользователю', [
                'report_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
        }

        return back()->with('success', 'Анкета одобрена');
    }

    /* Отклонение анкеты при модерации */
    public function reject(Profile $profile, Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $request->validate([
            'reason' => 'required|string|min:5|max:1000',
        ]);

        $profile->update([
            'status' => 'rejected',
            'is_active' => false,
            'rejection_reason' => $request->reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now(),
        ]);

        try {
            if ($profile->user?->email) {
                $profile->user->notify(
                    new StatusChangedNotification(
                        'rejected',
                        $request->reason
                    )
                );
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email пользователю', [
                'report_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
        }

        return redirect()
            ->route('admin.profiles.index')
            ->with('success', 'Анкета отклонена');
    }

    public function showRejectForm(Profile $profile)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.profiles.reject', compact('profile'));
    }

    /* создаем анкету пользователя из админки */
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

    public function unblock(Profile $profile)
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            abort(403);
        }
        $user = $profile->user;
        if (!$user) {
            return back()->with('error', 'Пользователь не найден');
        }
        if (!$user->is_blocked) {
            return back()->with('error', 'Пользователь и так не заблокирован');
        }
        // Разблокировка
        $user->update([
            'is_blocked' => false,
            'blocked_until' => null,
        ]);

        // УДАЛЯЕМ уведомления о блокировке
        $user->notifications()
            ->where('type', \App\Notifications\UserBlockedNotification::class)
            ->delete();

        try {
            if ($profile->user?->email) {
                $profile->user->notify(
                    new StatusChangedNotification('unblock')
                );
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email пользователю', [
                'report_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
        }

        return back()->with('success', 'Пользователь разблокирован');
    }

    public function block(Profile $profile)
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            abort(403);
        }
        $user = $profile->user;
        if (!$user) {
            return back()->with('error', 'Пользователь не найден');
        }
        if ($user->is_blocked) {
            return back()->with('error', 'Пользователь уже заблокирован');
        }

        $blockedUntil = now()->addDays(7);
        // блокируем
        $user->update([
            'is_blocked' => true,
            'blocked_until' => $blockedUntil,
        ]);

        // причина (можно захардкодить или передавать)
        $reason = 'Нарушение правил платформы';

        // уведомление на почту
        try {
            if ($profile->user?->email) {
                $profile->user->notify(
                    new StatusChangedNotification('block')
                );
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email пользователю', [
                'report_id' => $profile->id,
                'error' => $e->getMessage()
            ]);
        }

        // уведомление в ЛК
        $user->notify(new UserBlockedNotification($blockedUntil, $reason));

        return back()->with('success', 'Пользователь заблокирован');
    }

}
