<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChildUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @param  array<int, int|null>  $caregiverIds
     */
    public function __construct(
        public int $childId,
        public string $action,
        public array $caregiverIds = [],
    ) {}

    /**
     * @return array<int, PrivateChannel>
     */
    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel('admin.dashboard'),
        ];

        $ids = array_values(array_unique(array_filter($this->caregiverIds, fn (?int $id): bool => $id !== null)));

        foreach ($ids as $caregiverId) {
            $channels[] = new PrivateChannel("caregiver.{$caregiverId}");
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
            'entity' => 'child',
            'child_id' => $this->childId,
            'action' => $this->action,
        ];
    }
}

