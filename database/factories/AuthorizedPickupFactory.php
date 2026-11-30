<?php

namespace Database\Factories;

use App\Models\AuthorizedPickup;
use App\Models\Child;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuthorizedPickup>
 */
class AuthorizedPickupFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'child_id' => Child::factory(),
            'name' => fake()->name(),
            'relationship' => fake()->randomElement(['Nenek', 'Kakek', 'Tante', 'Om', 'Pengasuh']),
            'phone' => '08'.fake()->numerify('##########'),
        ];
    }
}
