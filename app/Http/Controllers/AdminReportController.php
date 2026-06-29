<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Report;
use App\Models\SupportMessage;
use App\Models\User;
use App\Notifications\ReportStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Notifications\UserBlockedNotification;
use Illuminate\Support\Facades\DB;

class AdminReportController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        if (!auth()->user() || !auth()->user()->is_admin) {
            abort(403, 'Доступ запрещен');
        }

        $status = request('status'); // null = все
        $query = Report::with(['reporter', 'reportedUser', 'profile'])
            ->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(5)->withQueryString();

        $usersCount = User::count();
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

        return view('admin.reports.index', compact(
            'reports',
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
        ));
    }

    public function review(Report $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('error', 'Жалоба уже обработана');
        }

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($report) {
                $blockedUntil = now()->addDays(7);
                $reason = $report->reason ?? 'жалоба на нарушение правил';

                $user = $report->reportedUser;

                $user->update([
                    'is_blocked' => true,
                    'blocked_until' => $blockedUntil,
                ]);

                $report->update([
                    'status' => 'reviewed',
                    'handled_by' => auth()->id(),
                    'handled_at' => now(),
                ]);
            });

            // Уведомляем нарушителя
            try {
                if ($report->reportedUser?->email) {
                    $report->reportedUser->notify(
                        new UserBlockedNotification(
                            $report->reportedUser->blocked_until,
                            $report->reason
                        )
                    );
                }
            } catch (\Throwable $e) {
                logger()->warning('Не удалось отправить email нарушителю', [
                    'report_id' => $report->id,
                    'error' => $e->getMessage()
                ]);
            }

            // Уведомляем жалобщика
            try {
                if ($report->reporter?->email) {
                    $report->reporter->notify(
                        new ReportStatusNotification('reviewed', $report->reason)
                    );
                }
            } catch (\Throwable $e) {
                logger()->warning('Не удалось отправить email жалобщику', [
                    'report_id' => $report->id,
                    'error' => $e->getMessage()
                ]);
            }

            return back()->with('success', 'Жалоба рассмотрена');

        } catch (\Throwable $e) {
            logger()->error('Ошибка review report', [
                'report_id' => $report->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Ошибка обработки жалобы');
        }
    }

    public function reject(Report $report)
    {
        if ($report->status !== 'pending') {
            return back()->with('error', 'Жалоба уже обработана');
        }

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($report) {
                $report->update([
                    'status' => 'rejected',
                    'handled_by' => auth()->id(),
                    'handled_at' => now(),
                ]);
            });

            try {
                if ($report->reporter?->email) {
                    $report->reporter->notify(
                        new ReportStatusNotification('rejected', $report->reason)
                    );
                }
            } catch (\Throwable $e) {
                logger()->warning('Не удалось отправить email жалобщику', [
                    'report_id' => $report->id,
                    'error' => $e->getMessage()
                ]);
            }

            return back()->with('success', 'Жалоба отклонена');

        } catch (\Throwable $e) {
            logger()->error('Ошибка reject report', [
                'report_id' => $report->id,
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Ошибка обработки жалобы');
        }
    }
}
