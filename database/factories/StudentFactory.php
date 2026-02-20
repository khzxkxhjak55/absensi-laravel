<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'class_id' => SchoolClass::factory(),
            'nis' => fake()->unique()->numerify('##########'),
        ];
    }
}
