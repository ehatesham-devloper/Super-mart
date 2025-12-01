<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'sku' => $this->faker->optional()->bothify('SKU-####'),
            'name' => $name,
            'slug' => null, // will be generated in seeder to ensure uniqueness
            'short_description' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'sale_price' => $this->faker->optional()->randomFloat(2, 5, 900),
            'stock' => $this->faker->numberBetween(0, 200),
            'is_stock_tracked' => 1,
            'status' => 1,
        ];
    }
}
