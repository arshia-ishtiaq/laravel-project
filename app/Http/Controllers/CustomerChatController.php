<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Desk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CustomerChatController extends Controller
{
    public function show(): View
    {
        $now = now()->setTimezone('Europe/London');
        $isOpen = $now->hour >= 9 && $now->hour < 17;

        return view('chat.widget', compact('isOpen'));
    }

    public function start(Request $request): JsonResponse
    {
        $request->validate([
            'desk' => ['required', 'string', 'exists:desks,name'],
        ]);

        $desk = Desk::where('name', $request->desk)->firstOrFail();
        $now = now()->setTimezone('Europe/London');
        $isOpen = $now->hour >= 9 && $now->hour < 17;

        $chat = Chat::create([
            'desk_id' => $desk->id,
            'status' => $isOpen ? 'waiting' : 'out_of_hours',
            'customer_token' => Str::random(64),
        ]);

        return response()->json([
            'chat_id' => $chat->id,
            'token' => $chat->customer_token,
            'out_of_hours' => ! $isOpen,
        ]);
    }

    public function send(Request $request, Chat $chat): JsonResponse
    {
        abort_if($request->input('token') !== $chat->customer_token, 403);

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        abort_if(! in_array($chat->status, ['waiting', 'active']), 422);

        $message = $chat->messages()->create([
            'sender_type' => 'customer',
            'message' => $request->message,
        ]);

        return response()->json([
            'id' => $message->id,
            'created_at' => $message->created_at->format('H:i'),
        ]);
    }

    public function poll(Request $request, Chat $chat): JsonResponse
    {
        abort_if($request->query('token') !== $chat->customer_token, 403);

        $messages = $chat->messages()
            ->where('id', '>', (int) $request->query('since', 0))
            ->where('sender_type', 'agent')
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'message' => $m->message,
                'created_at' => $m->created_at->format('H:i'),
            ]);

        $agent = null;
        if ($chat->agent_id) {
            $chat->loadMissing('agent');
            $agent = ['name' => $chat->agent->name];
        }

        return response()->json([
            'status' => $chat->status,
            'agent' => $agent,
            'messages' => $messages,
        ]);
    }

    public function leaveMessage(Request $request, Chat $chat): JsonResponse
    {
        abort_if($request->input('token') !== $chat->customer_token, 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $chat->update([
            'customer_name' => $request->name,
            'customer_email' => $request->email,
        ]);

        $chat->messages()->create([
            'sender_type' => 'customer',
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

    public function end(Request $request, Chat $chat): JsonResponse
    {
        abort_if($request->input('token') !== $chat->customer_token, 403);

        $chat->update(['status' => 'closed']);

        return response()->json(['success' => true]);
    }
}
