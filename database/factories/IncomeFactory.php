<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IncomeFactory extends Factory
{
    public function definition(): array
    {
        $sources = [
            'Iuran Warga Bulanan',
            'Bantuan Kelurahan',
            'Donasi',
            'Sumbangan Kegiatan',
        ];

        return [
            'date' => fake()->dateTimeBetween('-6 months', 'now'),
            'source' => fake()->randomElement($sources),
            'amount' => fake()->numberBetween(500000, 10000000),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}