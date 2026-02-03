<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->paragraph(3),
            'photo' => null, // Nanti diisi manual atau skip untuk testing
        ];
    }
}