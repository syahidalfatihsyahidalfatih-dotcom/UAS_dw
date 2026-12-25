<?php

namespace Database\Factories;

use App\Models\MaritimeCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaritimeCourse>
 */
class MaritimeCourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(4, true),
            'summary' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'duration_days' => fake()->numberBetween(3, 30),
            'requirements' => "Usia minimal 18 tahun.\nMampu berenang dasar.",
            'image' => 'samples/keselamatan-laut.jpg',
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
