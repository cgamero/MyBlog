<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'slug' => fake()->unique()->slug(),
            'image_path' => fake()->imageUrl(640, 480, 'posts'),
            'extract' => fake()->paragraph(),
            'body' => fake()->paragraph(20,true),
            'is_published' => fake()->boolean(),
            //'published_at' => fake()->dateTimeBetween('-1 week', '+1 week'),
            'category_id' => \App\Models\Category::all()->random()->id,
            'user_id' => \App\Models\User::all()->random()->id,
        ];
    }
}
