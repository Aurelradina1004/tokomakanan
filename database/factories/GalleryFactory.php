<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);
        $image = fake()->imageUrl(1080, 1350, 'dessert', true);
        $tags = collect(fake()->words(fake()->numberBetween(2, 5)))
            ->map(fn ($tag) => Str::slug($tag, '-'))
            ->unique()
            ->values()
            ->all();

        return [
            'user_id' => User::factory(),
            'recipe_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'description' => fake()->paragraph(3),
            'image_path' => $image,
            'tags' => $tags,
            'is_public' => true,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'approved_at' => fake()->boolean(70) ? fake()->dateTimeBetween('-5 months', 'now') : null,
            'flagged_at' => null,
            'moderation_status' => fake()->boolean(80) ? 'approved' : 'pending',
            'moderated_by_id' => null,
            'moderation_notes' => null,
            'featured_at' => null,
        ];
    }

    public function withRecipe(Recipe $recipe): static
    {
        return $this->state(fn () => [
            'recipe_id' => $recipe->getKey(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'moderation_status' => 'pending',
            'is_public' => false,
            'published_at' => null,
            'approved_at' => null,
        ]);
    }
}
