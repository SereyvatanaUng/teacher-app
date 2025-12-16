<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'degree' => fake()->randomElement([
                'Bachelor of Education',
                'Bachelor of Science',
                'Bachelor of Arts',
                'Master of Education',
                'Master of Science',
                'Master of Arts',
                'Doctor of Philosophy (PhD)',
                'Doctor of Education (EdD)',
            ]),
            'tel' => fake()->phoneNumber(),
        ];
    }
}
