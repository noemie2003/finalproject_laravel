<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'isbn' => fake()->unique()->isbn13(),
            'description' => fake()->paragraph(5),
            'pages' => fake()->numberBetween(100, 1000),
            'published_year' => fake()->year(),
            'author_id' => Author::factory(),
            'category_id' => Category::factory(),
        ];
    }
}