<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory()->count(5)->create();

        $doctors = User::factory()
            ->count(10)
            ->doctor()
            ->hasDoctorProfile()
            ->create();

        foreach ($doctors as $doctor) {
            Post::factory()
                ->count(3)
                ->create([
                    'doctor_id' => $doctor->doctorProfile->id,
                    'category_id' => $categories->random()->id,
                ]);
        }

        // Create some additional posts
        Post::factory()
            ->count(20)
            ->create([
                'doctor_id' => $doctors->random()->doctorProfile->id,
                'category_id' => $categories->random()->id,
            ]);
    }
}
