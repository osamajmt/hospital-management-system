<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Default password
            'phone_number' => fake()->phoneNumber(),
            'profile_image' => fake()->optional()->imageUrl(),
            'birth_date' => fake()->optional()->date(),
            'user_type' => fake()->randomElement([1, 2, 3]), // 1=Admin, 2=Doctor, 3=User
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'remember_token' => \Illuminate\Support\Str::random(10),
        ];
    }

    // State method for doctors
    public function doctor(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => 2, // Force user_type to be Doctor
        ]);
    }

    // State method for inactive users
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => 0,
        ]);
    }
}
