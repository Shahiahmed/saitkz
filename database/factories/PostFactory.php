<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['kk' => fake()->sentence(5), 'ru' => fake()->sentence(5)],
            'slug' => fake()->unique()->slug(4),
            'excerpt' => ['kk' => fake()->sentence(15), 'ru' => fake()->sentence(15)],
            'body' => ['kk' => '<p>'.fake()->paragraph().'</p>', 'ru' => '<p>'.fake()->paragraph().'</p>'],
            'published_at' => fake()->dateTimeBetween('-2 years', '-1 day'),
            'is_published' => true,
        ];
    }

    /**
     * Черновик: на сайте не виден, только в админке.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    /**
     * Опубликован, но с датой в будущем — появится на сайте в этот день.
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => now()->addWeek(),
        ]);
    }
}
