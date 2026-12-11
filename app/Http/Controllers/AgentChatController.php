<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentChatController extends Controller
{
    public function show(Chat $chat): View
    {
        $this->authorizeAccess($chat);
        $chat->load('desk', 'agent', 'messages');

        return view('agent.chat', compact('chat'));
    }

    public function accept(Chat $chat): RedirectResponse
    {
        $this->authorizeAccess($chat);
        abort_if($chat->status !== 'waiting', 422, 'Chat is no longer waiting.');

        $chat->update(['status' => 'active', 'agent_id' => auth()->id()]);

        return redirect()->route('agent.chat.show', $chat);
    }

    public function send(Request $request, Chat $chat): JsonResponse
    {
        $this->authorizeReply($chat);
        abort_if($chat->status !== 'active', 422, 'Chat is not active.');

        $request->validate(['message' => ['required', 'string', 'max:2000']]);

        $message = $chat->messages()->create([
            'sender_type' => 'agent',
            'message' => $request->message,
        ]);

        return response()->json([
            'id' => $message->id,
            'created_at' => $message->created_at->format('H:i'),
        ]);
    }

    public function poll(Request $request, Chat $chat): JsonResponse
    {
        $this->authorizeAccess($chat);

        $messages = $chat->messages()
            ->where('id', '>', (int) $request->query('since', 0))
            ->where('sender_type', 'customer')
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'message' => $m->message,
                'created_at' => $m->created_at->format('H:i'),
            ]);

        return response()->json([
            'status' => $chat->fresh()->status,
            'messages' => $messages,
        ]);
    }

    public function close(Chat $chat): RedirectResponse
    {
        $this->authorizeReply($chat);

        $chat->update(['status' => 'closed']);

        return redirect()->route('dashboard')->with('success', 'Chat closed.');
    }

    public function markReplied(Chat $chat): RedirectResponse
    {
        $this->authorizeAccess($chat);
        abort_if($chat->status !== 'out_of_hours', 422, 'Chat is not an offline message.');

        $newState = ! $chat->replied;
        $chat->update(['replied' => $newState]);

        return back()->with('success', 'Marked as '.($newState ? 'replied' : 'pending').'.');
    }

    private function authorizeAccess(Chat $chat): void
    {
        $user = auth()->user();
        if ($user->role === 'supervisor') {
            return;
        }

        $deskIds = $user->desks()->pluck('desks.id');
        abort_if(! $deskIds->contains($chat->desk_id), 403, 'You are not assigned to this desk.');
    }

    private function authorizeReply(Chat $chat): void
    {
        $user = auth()->user();
        if ($user->role === 'supervisor') {
            return;
        }

        abort_if($chat->agent_id !== $user->id, 403, 'You are not assigned to this chat.');
    }
}
