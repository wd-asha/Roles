<?php
namespace App\Http\Controllers;

use App\Models\Profile;

class BlacklistController extends Controller
{
    public function index()
    {
        $blockedIds = auth()->user()
            ->blockedUsers()
            ->pluck('users.id');

        $profiles = Profile::whereIn('user_id', $blockedIds)
            ->with(['user', 'mainPhoto'])
            ->paginate(8);

        return view('blacklist.index', compact('profiles'));
    }
}
