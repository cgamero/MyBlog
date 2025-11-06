<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Carlos Gamero',
            'email' => 'escagc@hotmail.com',
            'password' => bcrypt('000000'),
        ]);

        Category::factory(10)->create();
        Post::factory(100)->create();
    }
}
