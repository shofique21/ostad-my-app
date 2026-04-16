<?php

namespace Database\Factories;

use App\Models\Donar;
use Illuminate\Database\Eloquent\Factories\Factory;

class DonarFactory extends Factory
{
    protected $model = Donar::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('##########'),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'gender' => fake()->randomElement(['Male', 'Female', 'Other']),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'last_donation_date' => fake()->date('Y-m-d', 'now'),
            'status' => fake()->randomElement(['active', 'inactive']),
            'donate_count' => fake()->numberBetween(0, 20),
        ];
    }
}
