<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CareSessionUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $sessionId,
        public int $childId,
        public ?int $caregiverId,
        public string $tokenHash,
        public string $action,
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
            'entity' => 'session',
            'session_id' => $this->sessionId,
            'child_id' => $this->childId,
            'action' => $this->action,
        ];
    }
}

