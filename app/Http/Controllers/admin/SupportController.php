<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Report;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SupportMessage;
use App\Notifications\SupportReplyNotification;
use Illuminate\Support\Facades\Log;

class SupportController extends Controller
{
    // Список пользователей, у которых есть переписка
    public function index()
    {
        $usersCount = User::all()->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $usersNotProfile = $usersCount - $profilesCount - 1;
        $blockedCount = User::where('is_blocked', 1)->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        $users = \App\Models\User::whereHas('supportMessages')
            ->withCount(['supportMessages as unread_count' => function ($q) {
                $q->where('from_support', false)
                    ->where('is_read', false);
            }])
            ->orderByDesc('unread_count')
            ->get();

        return view('admin.support.index',
            compact(
                'users',
                'usersCount',
                'pendingCount',
                'profilesCount',
                'rejectedCount',
                'reportsCount',
                'reportsPendingCount',
                'reportsRejectedCount',
                'unreadSupportCount',
                'usersNotProfile',
                'blockedCount'
            )
        );
    }

    // Чат с конкретным пользователем
    public function chat(User $user)
    {
        // Помечаем все сообщения пользователя как прочитанные
        SupportMessage::where('user_id', $user->id)
            ->where('from_support', false)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = SupportMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->get();

        $usersCount = User::all()->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $blockedCount = User::where('is_blocked', 1)->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        return view('admin.support.chat',
            compact(
                'user',
                'messages',
                'usersCount',
                'pendingCount',
                'profilesCount',
                'rejectedCount',
                'reportsCount',
                'reportsPendingCount',
                'reportsRejectedCount',
                'unreadSupportCount',
                'blockedCount',
            )
        );
    }

    // Отправка сообщения от поддержки
    public function sendMessage(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        SupportMessage::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
            'from_support' => true,
        ]);

        $user = User::find($request->user_id);

        if ($user && $user->email) {
            try {
                $user->notify(
                    new SupportReplyNotification($request->message)
                );
            } catch (\Throwable $e) {
                Log::error('Support email failed', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('admin.support.chat', $request->user_id);
    }
}
