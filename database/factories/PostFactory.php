<?php

namespace Database\Factories;

use App\Models\doctor_profile;
use App\Models\DoctorProfile;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'doctor_id' => doctor_profile::factory(),
            'title' => fake()->sentence(),
            'category_id' => Category::factory(),
            'body' => fake()->paragraphs(3, true),
            'image' => fake()->optional()->imageUrl(640, 480, 'medical', true),
            'date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
        ];
    }

    public function category(int $categoryId): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $categoryId,
        ]);
    }

    public function doctor(int $doctorId): static
    {
        return $this->state(fn (array $attributes) => [
            'doctor_id' => $doctorId,
        ]);
    }

    public function withoutImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => null,
        ]);
    }
}
