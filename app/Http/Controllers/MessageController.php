<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * @param User $user
     * @return RedirectResponse
     */
    public function start(User $user)
    {
        $conversation = Conversation::findOrCreate(auth()->id(), $user->id);
        return redirect()->route('messages.show', $conversation);
    }

    /**
     * @param Conversation $conversation
     * @return Factory|View|\Illuminate\View\View
     */
    public function show(Conversation $conversation)
    {
        /*if (auth()->user()->isBlockedWith($conversation->otherUser()->id)) {
            abort(403, 'Диалог недоступен.');
        }*/

        if (auth()->check() && auth()->user()->isBlockedWith($conversation->otherUser()->id)) {
            abort(403, 'Диалог недоступен.');
        }

        $this->authorizeConversation($conversation);
        $otherUser = $conversation->getOtherUser(auth()->id());

        $messages = $conversation->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        $conversation->messages()
            ->whereNull('read_at')
            ->where('sender_id', '!=', auth()->id())
            ->update([
                'read_at' => now()
            ]);

        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    /**
     * @param Request $request
     * @param Conversation $conversation
     * @return RedirectResponse
     */
    public function send(Request $request, Conversation $conversation)
    {
        $receiver = User::findOrFail($request->receiver_id);

        if (auth()->user()->isBlockedWith($receiver->id)) {
            return back()->with('error', 'Отправка сообщений невозможна.');
        }

        $this->authorizeConversation($conversation);

        $request->validate([
            'body' => 'required|string|max:5000'
        ]);

        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $request->body
        ]);

        return back();
    }

    /**
     * @param $conversation
     * @return void
     */
    private function authorizeConversation($conversation)
    {
        if (!in_array(auth()->id(), [
            $conversation->user_one_id,
            $conversation->user_two_id
        ])) {
            abort(403);
        }
    }
}
