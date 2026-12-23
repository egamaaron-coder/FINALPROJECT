<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(['name' => 'Classics'], [
            'description' => 'Classic literature', 'status' => 'Active',
        ]);

        Book::firstOrCreate(['isbn' => '9780143039693'], [
            'title' => 'Noli Me Tangere', 'author' => 'Jose Rizal',
            'category_id' => $category->id, 'publication_date' => '2006-06-27',
            'quantity' => 2, 'availability' => true,
        ]);
    }
}
