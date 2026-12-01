<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $parent = Category::firstOrCreate(['name' => 'Жанры', 'parent_id' => null]);

        foreach (['Комедия', 'Драма', 'Фантастика', 'Триллер', 'Мультфильм'] as $name) {
            Category::firstOrCreate(['name' => $name, 'parent_id' => $parent->id]);
        }
    }
}
