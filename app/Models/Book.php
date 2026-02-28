<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use Hasfactory; 
    
    protected $fillable = [
        'id',    
        'title',
        'isbn',
        'category_id',
        'author_id',
        'cover_image',
        'description',
        'published_at'
    ];

    // 🔹 Relationship

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}