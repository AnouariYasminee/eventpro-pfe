<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.' . $this->message->conversation_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->message->id,
            'body'           => $this->message->body,
            'sender_id'      => $this->message->sender_id,
            'sender_name'    => $this->message->sender->name,
            'sender_avatar'  => $this->message->sender->avatar
                                ? asset('storage/' . $this->message->sender->avatar)
                                : 'https://ui-avatars.com/api/?name=' . urlencode($this->message->sender->name) . '&background=1a1a2e&color=a855f7',
            'created_at'     => $this->message->created_at->format('H:i'),
            'conversation_id'=> $this->message->conversation_id,
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}