<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Appetizers', 'slug' => 'appetizers', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Main Courses', 'slug' => 'main-courses', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Salads', 'slug' => 'salads', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Desserts', 'slug' => 'desserts', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Beverages', 'slug' => 'beverages', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'Soups', 'slug' => 'soups', 'sort_order' => 6, 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
