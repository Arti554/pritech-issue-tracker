<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->catchPhrase(),
            'description' => fake()->paragraph(),
            'start_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'deadline' => fake()->dateTimeBetween('now', '+3 months'),
        ];
    }
}