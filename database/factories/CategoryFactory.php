<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(2, true);
        return [
            'name' => ucfirst($name),
            'description' => fake()->sentence(),
            'slug' => Str::slug($name),
            'is_active' => fake()->boolean(80),
        ];
    }
}