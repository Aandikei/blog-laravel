<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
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
        $title = fake()->name();
        return [
            //
            'title' => $title,
            'slug' => Str::slug($title),
            'author_id' => User::factory(),
            'date' => fake()->date(),
            'body' => fake()->text(),
        ];
    }
}
