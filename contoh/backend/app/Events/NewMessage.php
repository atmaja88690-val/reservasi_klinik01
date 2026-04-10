<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public readonly Message $message)
    {
    }

    public function broadcastOn(): Channel
    {
        // Public channel — no auth signature needed from mobile clients
        return new \Illuminate\Broadcasting\Channel("chat.{$this->message->chat_session_id}");
    }

    public function broadcastAs(): string
    {
        return 'new.message';
    }

    public function broadcastWith(): array
    {
        $sender = $this->message->sender;

        return [
            'message_id'      => $this->message->id,
            'chat_session_id' => $this->message->chat_session_id,
            'sender_id'       => $this->message->sender_id,
            'sender_name'     => $sender?->name,
            'content'         => $this->message->content,
            'created_at'      => $this->message->created_at?->toISOString(),
        ];
    }
}
