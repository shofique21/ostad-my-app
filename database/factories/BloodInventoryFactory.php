<?php

namespace Database\Factories;

use App\Models\BloodInventory;
use App\Models\Donar;
use App\Models\Recipient;
use Illuminate\Database\Eloquent\Factories\Factory;

class BloodInventoryFactory extends Factory
{
    protected $model = BloodInventory::class;

    public function definition(): array
    {
        $donars = Donar::all()->pluck('id')->toArray();
        $recipients = Recipient::all()->pluck('id')->toArray();

        return [
            'donar_id' => fake()->randomElement($donars),
            'recipient_id' => count($recipients) > 0 ? fake()->randomElement($recipients) : null,
            'blood_group' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'quantity' => fake()->numberBetween(1, 3),
            'required_date' => fake()->date('Y-m-d', '+30 days'),
            'received_date' => fake()->date('Y-m-d', 'now'),
        ];
    }
}
