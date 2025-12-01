<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create regular user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Create some categories
        Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Electronic devices and gadgets',
            'status' => 1,
        ]);

        Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'Fashion and apparel',
            'status' => 1,
        ]);

        Category::create([
            'name' => 'Books',
            'slug' => 'books',
            'description' => 'Educational and entertainment books',
            'status' => 1,
        ]);

        // Create 10 products
        $categoryIds = Category::pluck('id')->toArray();

        Product::factory()->count(10)->make()->each(function($product) use ($categoryIds) {
            $product->category_id = Arr::random($categoryIds);
            $product->slug = Str::slug($product->name) . '-' . Str::random(4);
            $product->save();
        });
    }
}

