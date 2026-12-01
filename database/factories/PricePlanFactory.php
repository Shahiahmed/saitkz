<?php

namespace Database\Factories;

use App\Models\PricePlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PricePlan>
 */
class PricePlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(PricePlan::CATEGORIES),
            'name' => ['kk' => fake()->unique()->words(2, true), 'ru' => fake()->unique()->words(2, true)],
            'term' => ['kk' => fake()->numberBetween(3, 30).' күн', 'ru' => fake()->numberBetween(3, 30).' дней'],
            'features' => ['kk' => implode("\n", fake()->sentences(3)), 'ru' => implode("\n", fake()->sentences(3))],
            'price' => fake()->numberBetween(6, 90) * 5000,
            'period' => 'once',
            'is_popular' => false,
            'sort' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Скрыт в админке — на странице цен не выводится.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
