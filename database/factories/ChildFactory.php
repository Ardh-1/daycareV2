<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Child>
 */
class ChildFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $firstName = fake()->firstName();

        return [
            'name' => $firstName.' '.fake()->lastName(),
            'nickname' => $firstName,
            'birth_date' => fake()->dateTimeBetween('-5 years', '-6 months')->format('Y-m-d'),
            'gender' => fake()->randomElement([Gender::Male, Gender::Female]),
            'photo_path' => null,
            'allergies' => null,
            'medical_notes' => null,
            'caregiver_id' => User::factory()->caregiver(),
            'is_active' => true,
        ];
    }

    public function withAllergies(string $allergies = 'Kacang dan susu sapi'): static
    {
        return $this->state(fn (array $attributes) => [
            'allergies' => $allergies,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
