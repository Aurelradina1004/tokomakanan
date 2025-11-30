<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'recipe_id' => Recipe::factory(),
            'user_id' => User::factory(),
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->paragraph(2),
            'is_public' => true,
            'is_pinned' => false,
            'approved_at' => fake()->dateTimeBetween('-3 months', 'now'),
            'flagged_at' => null,
            'moderation_status' => fake()->boolean(80) ? 'approved' : 'pending',
            'moderated_by_id' => null,
            'moderation_notes' => null,
            'hidden_at' => null,
        ];
    }

    public function withRecipe(Recipe $recipe): static
    {
        return $this->state(fn () => [
            'recipe_id' => $recipe->getKey(),
        ]);
    }

    public function withAuthor(User $user): static
    {
        return $this->state(fn () => [
            'user_id' => $user->getKey(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'moderation_status' => 'pending',
            'is_public' => false,
            'approved_at' => null,
        ]);
    }
}
