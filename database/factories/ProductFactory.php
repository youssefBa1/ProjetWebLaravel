<?php

namespace Database\Factories;

use App\Models\Media;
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
        return ['media_id' => Media::factory(), 'name' => fake()->words(3, true), 'format' => fake()->randomElement(['vinyl', 'bluray']), 'price' => fake()->randomFloat(2, 10, 100), 'stock' => fake()->numberBetween(0, 25)];
    }
}
