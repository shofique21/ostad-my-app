<?php

namespace Database\Seeders;

use App\Models\BloodInventory;
use App\Models\Donar;
use App\Models\Recipient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BloodInventorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $donars = Donar::all();
        $recipients = Recipient::all();

        if ($donars->isEmpty()) {
            $this->command->warn('No donars found. Skipping blood inventory seeding.');
            return;
        }

        BloodInventory::factory(10)->create([
            'donar_id' => fn () => $donars->random()->id,
            'recipient_id' => fn () => $recipients->isNotEmpty() ? $recipients->random()->id : null,
        ]);
    }
}
