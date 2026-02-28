<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use App\Models\Category;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Author::factory(10)->create();
        Category::factory(10)->create();
        Book::factory(20)->create();
    }
}
