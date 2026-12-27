<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => fake()->randomElement([
                'Alumni D4 Teknik Informatika 2025',
                'Mahasiswa D3 Akuntansi',
                'Ketua UKM Robotika Poliban',
            ]),
            'quote' => fake()->sentence(24),
            'initials' => strtoupper(fake()->lexify('??')),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}
