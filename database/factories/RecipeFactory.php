<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);
        $prep = fake()->numberBetween(10, 35);
        $cook = fake()->numberBetween(15, 45);
        $additional = fake()->randomElement([0, 5, 10, 15]);
        $total = $prep + $cook + $additional;

        $ingredients = collect(range(1, fake()->numberBetween(6, 12)))
            ->map(fn () => fake()->sentence(4))
            ->implode("\n");

        $instructions = collect(range(1, fake()->numberBetween(5, 10)))
            ->map(fn ($step) => $step.'. '.fake()->sentence(12))
            ->implode("\n");

        $image = fake()->imageUrl(1200, 900, 'dessert', true, null, true, 'jpg');

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'subtitle' => fake()->optional(0.6)->sentence(6),
            'summary' => fake()->paragraph(3),
            'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
            'prep_time_minutes' => $prep,
            'cook_time_minutes' => $cook,
            'additional_time_minutes' => $additional ?: null,
            'total_time_minutes' => $total,
            'servings' => fake()->numberBetween(4, 10),
            'calories_per_serving' => fake()->optional(0.5)->numberBetween(180, 520),
            'cover_image_path' => $image,
            'gallery_paths' => fake()->boolean(60)
                ? collect(range(1, fake()->numberBetween(2, 4)))->map(fn () => fake()->imageUrl(1200, 900, 'dessert', true))->all()
                : null,
            'ingredients' => $ingredients,
            'instructions' => $instructions,
            'tips' => fake()->optional(0.5)->sentence(10),
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'average_rating' => fake()->randomFloat(1, 3.5, 5.0),
            'reviews_count' => fake()->numberBetween(0, 25),
            'view_count' => fake()->numberBetween(50, 2500),
        ];
    }
}
