<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Class ' . fake()->unique()->bothify('??-###'),
            'grade' => fake()->randomElement(['10', '11', '12']),
        ];
    }
}
