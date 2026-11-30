<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SessionNoteCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $noteId,
        public int $sessionId,
        public int $childId,
        public ?int $caregiverId,
        public string $tokenHash,
        public string $recipient,
        public string $senderType,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel('admin.dashboard'),
            new Channel("session.{$this->tokenHash}"),
        ];

        if ($this->caregiverId !== null) {
            $channels[] = new PrivateChannel("caregiver.{$this->caregiverId}");
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'daycare.updated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'entity' => 'session_note',
            'note_id' => $this->noteId,
            'session_id' => $this->sessionId,
            'child_id' => $this->childId,
            'recipient' => $this->recipient,
            'sender_type' => $this->senderType,
        ];
    }
}

