<?php

namespace Database\Factories;

use App\Enums\CareSessionStatus;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CareSession>
 */
class CareSessionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $token = Str::random(64);

        return [
            'child_id' => Child::factory(),
            'caregiver_id' => User::factory()->caregiver(),
            'checked_in_at' => now()->subHours(2),
            'checked_in_by' => User::factory()->admin(),
            'checked_out_at' => null,
            'checked_out_by' => null,
            'pickup_code' => (string) random_int(10000, 99999),
            'pickup_code_attempts' => 0,
            'picked_up_by_name' => null,
            'access_token_hash' => hash('sha256', $token),
            'access_token_encrypted' => $token,
            'access_expires_at' => null,
            'status' => CareSessionStatus::Active,
        ];
    }

    public function withToken(string $plainToken): static
    {
        return $this->state(fn (array $attributes) => [
            'access_token_hash' => hash('sha256', $plainToken),
            'access_token_encrypted' => $plainToken,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_in_at' => now()->subHours(8),
            'checked_out_at' => now(),
            'picked_up_by_name' => fake()->name(),
            'access_expires_at' => now()->addHours(24),
            'status' => CareSessionStatus::Completed,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'checked_in_at' => now()->subDays(2),
            'checked_out_at' => now()->subDays(2)->addHours(8),
            'access_expires_at' => now()->subHours(2),
            'status' => CareSessionStatus::Completed,
        ]);
    }
}
