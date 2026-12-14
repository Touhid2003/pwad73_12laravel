<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'name' => fake()->name(),
             'description' => fake()->paragraph(4),
             'price' => fake()->numberBetween(50,500),
             'quantity' => fake()->numberBetween(5,500),
             'category_id' => fake()->numberBetween(1,30),
        ];
    }
}
