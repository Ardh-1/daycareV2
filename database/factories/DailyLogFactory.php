<?php

namespace Database\Factories;

use App\Enums\DailyLogType;
use App\Models\CareSession;
use App\Models\DailyLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DailyLog>
 */
class DailyLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'care_session_id' => CareSession::factory(),
            'user_id' => User::factory()->caregiver(),
            'type' => DailyLogType::Meal,
            'details' => [
                'menu' => 'Bubur ayam sayur',
                'portion' => 'habis',
            ],
            'note' => 'Makan dengan lahap.',
            'photo_path' => null,
            'logged_at' => now(),
        ];
    }
}
