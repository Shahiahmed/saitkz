<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_category_id' => ServiceCategory::factory(),
            'slug' => fake()->unique()->slug(3),
            'name' => ['kk' => fake()->words(3, true), 'ru' => fake()->words(3, true)],
            'description' => ['kk' => fake()->sentence(12), 'ru' => fake()->sentence(12)],
            'body' => ['kk' => '<p>'.fake()->paragraph().'</p>', 'ru' => '<p>'.fake()->paragraph().'</p>'],
            'image' => null,
            'thumb' => null,
            'sort' => 0,
            'is_published' => true,
        ];
    }

    /**
     * Скрыта в админке — страница услуги отдаёт 404.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }
}
