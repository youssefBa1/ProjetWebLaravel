<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['external_id' => (string) fake()->unique()->numberBetween(1, 999999), 'api_source' => 'tmdb', 'title' => fake()->sentence(3), 'type' => 'movie', 'description' => fake()->paragraph(), 'image_url' => fake()->imageUrl(), 'release_date' => fake()->date()];
    }
}
