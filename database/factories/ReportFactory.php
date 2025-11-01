<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-1 month', 'now');

        return [
            'period_start' => $start,
            'period_end' => $this->faker->dateTimeBetween($start, '+1 month'),
            'payload' => ['data' => $this->faker->words(5, true)],
            'path' => $this->faker->filePath(),
        ];
    }
}
