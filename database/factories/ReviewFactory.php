<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote' => fake()->sentence(16),
            'author' => fake()->name(),
            'role' => fake()->jobTitle(),
            'photo' => null,
            'sort' => 0,
            'is_published' => true,
        ];
    }
}
