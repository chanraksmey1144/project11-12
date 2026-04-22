<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@restaurant.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Staff User
        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@restaurant.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        // Kitchen User
        User::create([
            'name' => 'Kitchen Staff',
            'email' => 'kitchen@restaurant.com',
            'password' => bcrypt('password'),
            'role' => 'kitchen',
        ]);

        // Categories & Menu Items
        $appetizers = Category::create(['name' => 'Appetizers', 'slug' => 'appetizers', 'sort_order' => 1]);
        $mains = Category::create(['name' => 'Main Courses', 'slug' => 'main-courses', 'sort_order' => 2]);
        $pizzas = Category::create(['name' => 'Pizzas', 'slug' => 'pizzas', 'sort_order' => 3]);
        $burgers = Category::create(['name' => 'Burgers', 'slug' => 'burgers', 'sort_order' => 4]);
        $desserts = Category::create(['name' => 'Desserts', 'slug' => 'desserts', 'sort_order' => 5]);
        $beverages = Category::create(['name' => 'Beverages', 'slug' => 'beverages', 'sort_order' => 6]);

        // Appetizers
        MenuItem::create(['category_id' => $appetizers->id, 'name' => 'Spring Rolls', 'slug' => 'spring-rolls', 'description' => 'Crispy vegetable spring rolls with sweet chili sauce', 'price' => 8.99, 'is_featured' => true, 'preparation_time' => 10]);
        MenuItem::create(['category_id' => $appetizers->id, 'name' => 'Garlic Bread', 'slug' => 'garlic-bread', 'description' => 'Toasted bread with garlic butter and herbs', 'price' => 6.99, 'preparation_time' => 8]);
        MenuItem::create(['category_id' => $appetizers->id, 'name' => 'Caesar Salad', 'slug' => 'caesar-salad', 'description' => 'Fresh romaine lettuce with caesar dressing, croutons and parmesan', 'price' => 10.99, 'preparation_time' => 5]);
        MenuItem::create(['category_id' => $appetizers->id, 'name' => 'Chicken Wings', 'slug' => 'chicken-wings', 'description' => 'Spicy buffalo chicken wings with blue cheese dip', 'price' => 12.99, 'is_featured' => true, 'preparation_time' => 15]);

        // Main Courses
        MenuItem::create(['category_id' => $mains->id, 'name' => 'Grilled Salmon', 'slug' => 'grilled-salmon', 'description' => 'Fresh Atlantic salmon with lemon butter sauce and vegetables', 'price' => 24.99, 'is_featured' => true, 'preparation_time' => 20]);
        MenuItem::create(['category_id' => $mains->id, 'name' => 'Beef Steak', 'slug' => 'beef-steak', 'description' => 'Premium ribeye steak cooked to perfection with mashed potatoes', 'price' => 29.99, 'is_featured' => true, 'preparation_time' => 25]);
        MenuItem::create(['category_id' => $mains->id, 'name' => 'Chicken Parmesan', 'slug' => 'chicken-parmesan', 'description' => 'Breaded chicken breast with marinara sauce and melted mozzarella', 'price' => 18.99, 'preparation_time' => 20]);
        MenuItem::create(['category_id' => $mains->id, 'name' => 'Pasta Carbonara', 'slug' => 'pasta-carbonara', 'description' => 'Spaghetti with creamy egg sauce, pancetta and parmesan', 'price' => 16.99, 'preparation_time' => 15]);

        // Pizzas
        MenuItem::create(['category_id' => $pizzas->id, 'name' => 'Margherita Pizza', 'slug' => 'margherita-pizza', 'description' => 'Classic tomato sauce, mozzarella and fresh basil', 'price' => 14.99, 'is_featured' => true, 'preparation_time' => 15]);
        MenuItem::create(['category_id' => $pizzas->id, 'name' => 'Pepperoni Pizza', 'slug' => 'pepperoni-pizza', 'description' => 'Tomato sauce, mozzarella and pepperoni', 'price' => 16.99, 'preparation_time' => 15]);
        MenuItem::create(['category_id' => $pizzas->id, 'name' => 'BBQ Chicken Pizza', 'slug' => 'bbq-chicken-pizza', 'description' => 'BBQ sauce, grilled chicken, onions and mozzarella', 'price' => 18.99, 'preparation_time' => 15]);

        // Burgers
        MenuItem::create(['category_id' => $burgers->id, 'name' => 'Classic Burger', 'slug' => 'classic-burger', 'description' => 'Beef patty with lettuce, tomato, cheese and special sauce', 'price' => 13.99, 'is_featured' => true, 'preparation_time' => 12]);
        MenuItem::create(['category_id' => $burgers->id, 'name' => 'Bacon Cheeseburger', 'slug' => 'bacon-cheeseburger', 'description' => 'Beef patty with crispy bacon, cheddar cheese and pickles', 'price' => 15.99, 'preparation_time' => 12]);
        MenuItem::create(['category_id' => $burgers->id, 'name' => 'Veggie Burger', 'slug' => 'veggie-burger', 'description' => 'Plant-based patty with avocado and fresh vegetables', 'price' => 12.99, 'preparation_time' => 10]);

        // Desserts
        MenuItem::create(['category_id' => $desserts->id, 'name' => 'Chocolate Lava Cake', 'slug' => 'chocolate-lava-cake', 'description' => 'Warm chocolate cake with molten center and vanilla ice cream', 'price' => 9.99, 'is_featured' => true, 'preparation_time' => 12]);
        MenuItem::create(['category_id' => $desserts->id, 'name' => 'Tiramisu', 'slug' => 'tiramisu', 'description' => 'Classic Italian dessert with mascarpone and espresso', 'price' => 8.99, 'preparation_time' => 5]);
        MenuItem::create(['category_id' => $desserts->id, 'name' => 'Cheesecake', 'slug' => 'cheesecake', 'description' => 'New York style cheesecake with berry compote', 'price' => 8.99, 'preparation_time' => 5]);

        // Beverages
        MenuItem::create(['category_id' => $beverages->id, 'name' => 'Fresh Lemonade', 'slug' => 'fresh-lemonade', 'description' => 'Freshly squeezed lemonade with mint', 'price' => 4.99, 'preparation_time' => 3]);
        MenuItem::create(['category_id' => $beverages->id, 'name' => 'Iced Tea', 'slug' => 'iced-tea', 'description' => 'Refreshing iced tea with lemon', 'price' => 3.99, 'preparation_time' => 2]);
        MenuItem::create(['category_id' => $beverages->id, 'name' => 'Mango Smoothie', 'slug' => 'mango-smoothie', 'description' => 'Tropical mango smoothie blended with yogurt', 'price' => 6.99, 'preparation_time' => 5]);
        MenuItem::create(['category_id' => $beverages->id, 'name' => 'Coffee', 'slug' => 'coffee', 'description' => 'Freshly brewed premium coffee', 'price' => 3.49, 'preparation_time' => 3]);

        // Tables
        for ($i = 1; $i <= 10; $i++) {
            Table::create([
                'name' => "Table {$i}",
                'capacity' => $i <= 4 ? 2 : ($i <= 8 ? 4 : 6),
            ]);
        }
    }
}
