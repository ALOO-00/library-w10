<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'isbn' => fake()->unique()->numerify('978##########'),
            'title' => ucwords(fake()->words(3, true)),
            'published_year' => fake()->numberBetween(1950, 2026),
            'is_reference' => fake()->boolean(15),
            'cover_path' => null,
        ];
    }
}
