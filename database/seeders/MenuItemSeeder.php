<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $appetizers = Category::where('slug', 'appetizers')->first();
        $mainCourses = Category::where('slug', 'main-courses')->first();
        $salads = Category::where('slug', 'salads')->first();
        $desserts = Category::where('slug', 'desserts')->first();
        $beverages = Category::where('slug', 'beverages')->first();
        $soups = Category::where('slug', 'soups')->first();

        $items = [
            // Appetizers
            [
                'category_id' => $appetizers->id,
                'name' => 'Garlic Bread',
                'slug' => 'garlic-bread',
                'description' => 'Crispy bread with garlic and herbs',
                'price' => 4.99,
                'is_featured' => true,
                'is_available' => true,
                'preparation_time' => 10,
            ],
            [
                'category_id' => $appetizers->id,
                'name' => 'Mozzarella Sticks',
                'slug' => 'mozzarella-sticks',
                'description' => 'Fried mozzarella cheese sticks with marinara sauce',
                'price' => 5.99,
                'is_featured' => true,
                'is_available' => true,
                'preparation_time' => 12,
            ],
            // Main Courses
            [
                'category_id' => $mainCourses->id,
                'name' => 'Grilled Salmon',
                'slug' => 'grilled-salmon',
                'description' => 'Fresh salmon fillet with lemon butter sauce',
                'price' => 18.99,
                'is_featured' => true,
                'is_available' => true,
                'preparation_time' => 20,
            ],
            [
                'category_id' => $mainCourses->id,
                'name' => 'Ribeye Steak',
                'slug' => 'ribeye-steak',
                'description' => '12oz premium ribeye steak with seasonal vegetables',
                'price' => 24.99,
                'is_featured' => true,
                'is_available' => true,
                'preparation_time' => 25,
            ],
            [
                'category_id' => $mainCourses->id,
                'name' => 'Chicken Parmesan',
                'slug' => 'chicken-parmesan',
                'description' => 'Breaded chicken breast with marinara and melted cheese',
                'price' => 15.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 18,
            ],
            // Salads
            [
                'category_id' => $salads->id,
                'name' => 'Caesar Salad',
                'slug' => 'caesar-salad',
                'description' => 'Romaine lettuce, croutons, parmesan, and caesar dressing',
                'price' => 8.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 8,
            ],
            [
                'category_id' => $salads->id,
                'name' => 'Greek Salad',
                'slug' => 'greek-salad',
                'description' => 'Fresh tomatoes, cucumbers, feta cheese, and olives',
                'price' => 9.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 10,
            ],
            // Desserts
            [
                'category_id' => $desserts->id,
                'name' => 'Chocolate Lava Cake',
                'slug' => 'chocolate-lava-cake',
                'description' => 'Warm chocolate cake with molten center and vanilla ice cream',
                'price' => 7.99,
                'is_featured' => true,
                'is_available' => true,
                'preparation_time' => 12,
            ],
            [
                'category_id' => $desserts->id,
                'name' => 'Tiramisu',
                'slug' => 'tiramisu',
                'description' => 'Italian classic with layers of mascarpone and espresso',
                'price' => 6.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 5,
            ],
            // Beverages
            [
                'category_id' => $beverages->id,
                'name' => 'Fresh Orange Juice',
                'slug' => 'fresh-orange-juice',
                'description' => 'Freshly squeezed orange juice',
                'price' => 3.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => $beverages->id,
                'name' => 'Iced Coffee',
                'slug' => 'iced-coffee',
                'description' => 'Cold brew coffee with ice and cream',
                'price' => 4.50,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 3,
            ],
            // Soups
            [
                'category_id' => $soups->id,
                'name' => 'Tomato Soup',
                'slug' => 'tomato-soup',
                'description' => 'Creamy tomato soup with croutons',
                'price' => 5.99,
                'is_featured' => false,
                'is_available' => true,
                'preparation_time' => 10,
            ],
        ];

        foreach ($items as $item) {
            MenuItem::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
