<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 authors
        $authors = Author::factory(10)->create();
        
        // Create 5 categories
        $categories = Category::factory(5)->create();
        
        // Create 30 books with relationships
        Book::factory(30)->create([
            'author_id' => $authors->random()->id,
            'category_id' => $categories->random()->id,
        ]);
    }
}