<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'badge' => fake()->randomElement(['Prestasi Mahasiswa', 'Kompetisi Nasional', 'Organisasi & Bakat']),
            'title' => fake()->sentence(8),
            'description' => fake()->sentence(20),
            'image' => 'images/hero_poliban_kampus.jpg',
            'cta_label' => 'Baca Selengkapnya',
            'cta_url' => '/berita',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
