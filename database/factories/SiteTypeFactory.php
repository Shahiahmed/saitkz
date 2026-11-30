<?php

namespace Database\Factories;

use App\Models\SiteType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteType>
 */
class SiteTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['kk' => fake()->unique()->words(2, true), 'ru' => fake()->unique()->words(2, true)],
            'description' => ['kk' => fake()->sentence(), 'ru' => fake()->sentence()],
            'price' => fake()->numberBetween(30, 90) * 5000,
            'days' => fake()->numberBetween(5, 30),
            'sort' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Скрыт в админке — не показывается в калькуляторе и не принимается в заявке.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
