<?php

namespace Database\Factories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service' => 'Сайт жасау',
            'budget' => 'Талқылау барысында',
            'name' => fake()->firstName(),
            'phone' => '+7700'.fake()->numerify('#######'),
            'email' => fake()->safeEmail(),
            'task' => fake()->sentence(),
        ];
    }
}
