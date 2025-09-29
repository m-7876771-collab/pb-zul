<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PelajarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'no_matrik' => $this->faker->unique()->numerify('A####'),
            'cgpa' => $this->faker->randomFloat(2, 2.00, 4.00),
        ];
    }
}
