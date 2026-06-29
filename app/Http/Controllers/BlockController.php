<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    /**
     * @param User $user
     * @return RedirectResponse
     */
    public function store(User $user)
    {
        $auth = auth()->user();

        if ($auth->id === $user->id) {
            return back()->with('error', 'Нельзя заблокировать себя.');
        }

        UserBlock::firstOrCreate([
            'blocker_id' => $auth->id,
            'blocked_id' => $user->id,
        ]);

        return redirect()
            ->route('questionnaires')
            ->with('success', 'Пользователь заблокирован.');
    }

    /**
     * @param User $user
     * @return RedirectResponse
     */
    public function destroy(User $user)
    {
        UserBlock::where([
            'blocker_id' => auth()->id(),
            'blocked_id' => $user->id
        ])->delete();

        return back()->with('success', 'Пользователь разблокирован.');
    }
}
