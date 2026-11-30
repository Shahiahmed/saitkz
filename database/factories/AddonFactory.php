<?php

namespace Database\Factories;

use App\Models\Addon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Addon>
 */
class AddonFactory extends Factory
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
            'hint' => ['kk' => fake()->sentence(3), 'ru' => fake()->sentence(3)],
            'price' => fake()->numberBetween(4, 10) * 5000,
            'days' => fake()->numberBetween(1, 4),
            'sort' => 0,
            'is_active' => true,
        ];
    }

    /**
     * Скрыта в админке — не показывается в калькуляторе и не принимается в заявке.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
