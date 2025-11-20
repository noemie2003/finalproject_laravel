<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'isbn', 'description', 'pages', 
        'published_year', 'author_id', 'category_id'
    ];

    // Relationship: Book belongs to an author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // Relationship: Book belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}