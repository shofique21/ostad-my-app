<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $users = User::all();
        $categoryIds = DB::table('categories')->pluck('id')->toArray();

        $posts = [
            [
                
                'title' => 'Getting Started with Laravel',
                'slug' => 'getting-started-with-laravel',
                'excerpt' => 'Learn the basics of Laravel framework',
                'content' => 'Laravel is a powerful PHP framework that makes web development a breeze. In this article, we will explore the fundamentals of Laravel and how to get started.',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Modern Web Development Best Practices',
                'slug' => 'modern-web-development-best-practices',
                'excerpt' => 'Best practices for modern web development',
                'content' => 'Web development has evolved significantly over the years. Here are some best practices to follow in 2024.',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Introduction to React Hooks',
                'slug' => 'introduction-to-react-hooks',
                'excerpt' => 'Understanding React Hooks for functional components',
                'content' => 'React Hooks revolutionized how we write React components. Let dive deep into the most commonly used hooks.',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Database Optimization Techniques',
                'slug' => 'database-optimization-techniques',
                'excerpt' => 'How to optimize your database for better performance',
                'content' => 'Database performance is crucial for application speed. Learn various optimization techniques.',
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'Draft Article',
                'slug' => 'draft-article',
                'excerpt' => 'This is a draft article',
                'content' => 'This content is not yet published.',
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($posts as $post) {
            if (!DB::table('posts')->where('slug', $post['slug'])->exists()) {
                DB::table('posts')->insert([
                    'user_id' => $users->random()->id,
                    'category_id' => !empty($categoryIds) ? $categoryIds[array_rand($categoryIds)] : null,
                    'title' => $post['title'],
                    'slug' => $post['slug'],
                    'excerpt' => $post['excerpt'],
                    'content' => $post['content'],
                    'status' => $post['status'],
                    'published_at' => $post['published_at'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
