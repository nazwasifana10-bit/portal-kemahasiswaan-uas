<?php

namespace Database\Factories;

use App\Models\Club;
use App\Models\ClubEvent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClubEvent>
 */
class ClubEventFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(5);
        $startsAt = now()->addDays(fake()->numberBetween(1, 60))->setTime(9, 0);

        return [
            'club_id' => Club::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraphs(2, true),
            'location' => fake()->randomElement([
                'Auditorium Gedung Utama',
                'Gedung Student Center',
                'Gelanggang Olahraga Poliban',
            ]),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHours(3),
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
