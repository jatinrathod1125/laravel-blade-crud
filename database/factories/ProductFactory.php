<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => 'SKU-'.fake()->unique()->numberBetween(1000, 9999),
            'category' => fake()->randomElement(['Electronics', 'Home', 'Sports', 'Books', 'Fashion']),
            'price' => fake()->randomFloat(2, 99, 4999),
            'stock' => fake()->numberBetween(0, 200),
            'description' => fake()->sentence(),
            'is_active' => fake()->boolean(85),
        ];
    }
}
