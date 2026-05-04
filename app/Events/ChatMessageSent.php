<?php

namespace App\Events;

use App\Models\Chat;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public Chat $chat)
    {
        $this->chat->loadMissing(['sender', 'receiver']);
    }

    public function broadcastOn(): array
    {
        $first = min($this->chat->sender_id, $this->chat->receiver_id);
        $second = max($this->chat->sender_id, $this->chat->receiver_id);

        return [new PrivateChannel("chat.{$first}.{$second}")];
    }

    public function broadcastAs(): string
    {
        return 'chat.message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->chat->id,
            'sender_id' => $this->chat->sender_id,
            'sender_name' => $this->chat->sender?->name,
            'receiver_id' => $this->chat->receiver_id,
            'message' => $this->chat->message,
            'is_read' => $this->chat->is_read,
            'created_at' => $this->chat->created_at?->toIso8601String(),
        ];
    }
}
