<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class doctor_profileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->doctor(), // Create a doctor user first
            'speciality' => fake()->randomElement(['Cardiology', 'Neurology', 'Pediatrics', 'Dermatology']),
            'room' => 'Room ' . fake()->numberBetween(100, 999),
            'address' => fake()->address(),
        ];
    }

    // State method for a specific speciality
    public function speciality(string $speciality): static
    {
        return $this->state(fn (array $attributes) => [
            'speciality' => $speciality,
        ]);
    }
}
