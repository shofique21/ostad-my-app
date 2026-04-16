<?php

namespace Database\Factories;

use App\Models\Recipient;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecipientFactory extends Factory
{
    protected $model = Recipient::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('##########'),
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'hospital_name' => fake()->randomElement(['City General Hospital', 'St. Mary Medical Center', 'Metro Hospital', 'University Medical Center', 'Regional Hospital']),
            'hospital_address' => fake()->address(),
            'doctor_name' => 'Dr. ' . fake()->lastName(),
        ];
    }
}
