<?php

namespace Database\Factories;

use App\Models\Club;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Club>
 */
class ClubFactory extends Factory
{
    public function definition(): array
    {
        $name = 'UKM '.Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'field' => fake()->randomElement([
                'Penalaran & Teknologi',
                'Olahraga',
                'Seni & Budaya',
                'Sosial & Kerohanian',
            ]),
            'description' => fake()->paragraph(),
            'image' => 'images/ukm_kegiatan.jpg',
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
