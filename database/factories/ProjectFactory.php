<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->company(),
            'tag' => fake()->words(2, true),
            'description' => fake()->sentence(12),
            'url' => fake()->url(),
            'image' => 'projects/example.jpeg',
            'image_alt' => fake()->sentence(4),
            'image_centered' => false,
            'sort' => 0,
            'is_published' => true,
        ];
    }
}
