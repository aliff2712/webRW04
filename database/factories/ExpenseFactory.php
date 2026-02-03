<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        $descriptions = [
            'Sewa Sound System',
            'Konsumsi Peserta',
            'Doorprize',
            'Dekorasi',
            'Sewa Tenda',
            'Transport Panitia',
        ];

        return [
            'activity_id' => Activity::factory(), // Auto create activity jika belum ada
            'date' => fake()->dateTimeBetween('-6 months', 'now'),
            'description' => fake()->randomElement($descriptions),
            'amount' => fake()->numberBetween(100000, 5000000),
            'receipt_photo' => null,
        ];
    }
}