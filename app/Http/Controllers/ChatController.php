<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Http\Requests\Chat\StoreChatMessageRequest;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $chats = Chat::query()
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get();

        $conversations = $chats
            ->groupBy(function (Chat $chat) use ($userId): int {
                return $chat->sender_id === $userId ? $chat->receiver_id : $chat->sender_id;
            })
            ->map(function ($items) {
                return $items->sortByDesc('created_at')->first();
            })
            ->values();

        $users = User::query()->whereKeyNot($userId)->orderBy('name')->get();

        return view('chats.index', compact('conversations', 'users'));
    }

    public function show(User $user, Request $request): View
    {
        abort_unless($request->user()->id !== $user->id, 403);

        $messages = Chat::query()
            ->betweenUsers($request->user()->id, $user->id)
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        Chat::query()
            ->where('sender_id', $user->id)
            ->where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $first = min($request->user()->id, $user->id);
        $second = max($request->user()->id, $user->id);

        return view('chats.show', [
            'targetUser' => $user,
            'messages' => $messages,
            'channelName' => "chat.{$first}.{$second}",
        ]);
    }

    public function store(StoreChatMessageRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $chat = Chat::query()->create([
            'sender_id' => $request->user()->id,
            'receiver_id' => (int) $validated['receiver_id'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        broadcast(new ChatMessageSent($chat))->toOthers();

        return response()->json([
            'status' => 'ok',
            'message' => [
                'id' => $chat->id,
                'sender_id' => $chat->sender_id,
                'receiver_id' => $chat->receiver_id,
                'message' => $chat->message,
                'is_read' => $chat->is_read,
                'created_at' => $chat->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    public function markAsRead(User $user, Request $request): RedirectResponse
    {
        Chat::query()
            ->where('sender_id', $user->id)
            ->where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return redirect()->route('chats.show', $user);
    }
}
