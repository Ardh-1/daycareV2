<?php

namespace Database\Factories;

use App\Enums\GuardianRelationship;
use App\Models\Child;
use App\Models\Guardian;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Guardian>
 */
class GuardianFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'name' => fake()->name(),
            'relationship' => fake()->randomElement(GuardianRelationship::cases()),
            'phone' => '08'.fake()->numerify('##########'),
            'email' => fake()->safeEmail(),
            'address' => fake()->address(),
        ];
    }
}
