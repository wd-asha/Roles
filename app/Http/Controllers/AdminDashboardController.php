<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Report;
use App\Models\SupportMessage;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rules;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {

        $userId = auth()->id();
        $conversations = Conversation::where(function ($q) use ($userId) {
            $q->where('user_one_id', $userId)
                ->orWhere('user_two_id', $userId);
        })
            ->with([
                'messages' => function ($q) {
                    $q->latest()->limit(1);
                },
                'userOne',
                'userTwo'
            ])
            ->withCount([
                'messages as unread_count' => function ($q) use ($userId) {
                    $q->whereNull('read_at')
                        ->where('sender_id', '!=', $userId);
                }
            ])
            ->get()
            ->sortByDesc(function ($conversation) {
                return optional($conversation->messages->first())->created_at;
            });

        $usersCount = User::where('role', 'patient')->count();
        $usersAdminCount = User::where('role', 'admin')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $approvedCount = Profile::where('status', 'approved')->count();
        $blockedCount = User::where('is_blocked', 1)->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsReviewedCount = Report::where('status', 'reviewed')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount + $reportsReviewedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        return view('admin.dashboard',
            compact(
                'usersCount',
                'usersAdminCount',
                'pendingCount',
                'profilesCount',
                'rejectedCount',
                'reportsCount',
                'reportsPendingCount',
                'reportsRejectedCount',
                'reportsReviewedCount',
                'blockedCount',
                'unreadSupportCount',
                'usersNotProfile',
                'conversations',
                'approvedCount'
            )
        );
    }

    public function users(Request $request)
    {
        $usersCount = User::where('role', 'patient')->count();
        $usersAdminCount = User::where('role', 'admin')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $blockedCount = User::where('is_blocked', 1)->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        /* Реализация поиска */
        $query = User::query()->with('profile');
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->where('role','patient')->paginate(10);

        return view('admin.users.index',
            compact(
                'users',
                'usersCount',
                'usersAdminCount',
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

    public function admins(Request $request)
    {
        $usersCount = User::where('role', 'patient')->count();
        $usersAdminCount = User::where('role', 'admin')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $blockedCount = User::where('is_blocked', 1)->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        $admins = User::where('role', 'admin')->get();

        return view('admin.admins.index',
            compact(
                'admins',
                'usersCount',
                'usersAdminCount',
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

    public function edit($id)
    {
        $usersCount = User::where('role', 'patient')->count();
        $usersAdminCount = User::where('role', 'admin')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $blockedCount = User::where('is_blocked', 1)->count();
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        $admin = User::find($id);

        return view('admin.admins.edit',
            compact(
                'admin',
                'usersCount',
                'usersAdminCount',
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

    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
        }

        $data = $request->only('name', 'email', 'password');

        $admin->update($data);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Аккаунт обновлён');
    }

    public function destroy($id)
    {
        $admin = User::find($id);
        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Аккаунт удалён');
    }

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $usersCount = User::where('role', 'patient')->count();
        $usersAdminCount = User::where('role', 'admin')->count();
        $pendingCount = Profile::where('status', 'pending')->count();
        $approvedCount = Profile::where('status', 'approved')->count();
        $blockedCount = User::where('is_blocked', 1)->count();
        $rejectedCount = Profile::where('status', 'rejected')->count();
        $profilesCount = Profile::count();
        $reportsPendingCount = Report::where('status', 'pending')->count();
        $reportsRejectedCount = Report::where('status', 'rejected')->count();
        $reportsReviewedCount = Report::where('status', 'reviewed')->count();
        $reportsCount = $reportsPendingCount + $reportsRejectedCount + $reportsReviewedCount;
        $usersNotProfile = $usersCount - $profilesCount;
        $unreadSupportCount = SupportMessage::where('from_support', false)
            ->where('is_read', false)
            ->count();

        return view('admin.admins.create',
        compact(
            'usersCount',
            'usersAdminCount',
            'pendingCount',
            'profilesCount',
            'rejectedCount',
            'reportsCount',
            'reportsPendingCount',
            'reportsRejectedCount',
            'reportsReviewedCount',
            'blockedCount',
            'unreadSupportCount',
            'usersNotProfile',
            'approvedCount'
        ));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
            'is_admin' => 1,
            'is_blocked' => false,
            'email_verified_at' => now(), // подтверждение не требуется
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Новый аккаунт создан');
    }
}
