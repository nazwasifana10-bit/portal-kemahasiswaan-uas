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
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => 'berita',
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'category' => fake()->randomElement(['Prestasi', 'Akademik', 'Beasiswa', 'Pengumuman']),
            'excerpt' => fake()->sentence(18),
            'body' => fake()->paragraphs(3, true),
            'image' => 'images/berita_robotika.jpg',
            'status' => 'draft',
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'pengumuman',
        ]);
    }
}
