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
            'title' => ['kk' => fake()->company(), 'ru' => fake()->company()],
            'tag' => ['kk' => fake()->words(2, true), 'ru' => fake()->words(2, true)],
            'description' => ['kk' => fake()->sentence(12), 'ru' => fake()->sentence(12)],
            'category' => 'website',
            'url' => fake()->url(),
            'image' => 'projects/example.jpeg',
            'image_alt' => ['kk' => fake()->sentence(4), 'ru' => fake()->sentence(4)],
            'image_centered' => false,
            'sort' => 0,
            'is_featured' => true,
            'is_published' => true,
        ];
    }

    /**
     * Обычная работа из портфолио: видна на /portfolio, но не на главной.
     */
    public function notFeatured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => false,
        ]);
    }
}
