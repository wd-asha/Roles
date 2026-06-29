<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\SupportReplyNotification;
use Illuminate\Http\Request;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    public function index()
    {
        // Пометили как прочитанные
        SupportMessage::where('user_id', Auth::id())
            ->where('from_support', true)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Получили сообщения
        $messages = SupportMessage::where('user_id', Auth::id())
            ->orderBy('created_at', 'asc')
            ->get();

        return view('support.index', compact('messages'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        SupportMessage::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'from_support' => false,
            'is_read' => false,
        ]);

        return redirect()->route('support.index');
    }
}
