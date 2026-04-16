<?php

namespace Database\Seeders;

use App\Models\Recipient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipientSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Recipient::factory(5)->create();
    }
}
