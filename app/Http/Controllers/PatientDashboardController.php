<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;

class PatientDashboardController extends Controller
{
    public function index()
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

        $profile = Profile::where('user_id', auth()->id())->first();

        return view('patient.dashboard', compact('profile', 'conversations'));
    }

}
