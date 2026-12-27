<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(2, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => fake()->randomElement(['D3', 'D4']),
            'description' => fake()->paragraph(),
            'icon' => fake()->randomElement(['memory', 'computer', 'precision_manufacturing', 'account_balance']),
            'accreditation' => 'Baik Sekali',
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}
