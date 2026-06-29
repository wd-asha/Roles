<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use App\Notifications\AccountDeletedNotification;

class AccountController extends Controller
{
    /**
     * @return Factory|View|\Illuminate\View\View
     */
    public function edit()
    {
        return view('account.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
        }

        $user->update($request->only('name', 'email', 'password'));

        return redirect()->route('dashboard')->with('success', 'Аккаунт обновлён');
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        try {
            if ($user && !empty($user->email)) {
                $user->notify(new AccountDeletedNotification());
            }
        } catch (\Throwable $e) {
            logger()->warning('Не удалось отправить email об удалении аккаунта', [
                'user_id' => $user?->id,
                'error' => $e->getMessage(),
            ]);
        }

        Auth::logout();

        if ($user->profile) {
            $user->profile->photos->each->delete();
            $user->profile->delete();
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Аккаунт удалён');
    }
}
