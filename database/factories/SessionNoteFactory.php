<?php

namespace Database\Factories;

use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Models\CareSession;
use App\Models\SessionNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SessionNote>
 */
class SessionNoteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'care_session_id' => CareSession::factory(),
            'parent_id' => null,
            'sender_type' => NoteSenderType::Parent,
            'sender_user_id' => null,
            'recipient' => NoteRecipient::Caregiver,
            'body' => fake()->sentence(),
            'read_at' => null,
        ];
    }
}
