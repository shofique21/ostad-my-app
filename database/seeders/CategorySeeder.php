<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Articles about technology and gadgets'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'description' => 'Articles about lifestyle and living'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Articles about business and finance'],
            ['name' => 'Travel', 'slug' => 'travel', 'description' => 'Articles about travel and destinations'],
            ['name' => 'Health', 'slug' => 'health', 'description' => 'Articles about health and wellness'],
        ];

        foreach ($categories as $category) {
            if (!DB::table('categories')->where('slug', $category['slug'])->exists()) {
                DB::table('categories')->insert([
                    ...$category,
                    'created_at' => now(),
                ]);
            }
        }
    }
}
