<?php

namespace Database\Seeders;

use App\Models\Donar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DonarSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Donar::factory(5)->create();
    }
}
