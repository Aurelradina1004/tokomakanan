<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Recipe::count() > 0) {
            return;
        }

        $users = User::factory(8)->create();

        if (Category::count() === 0) {
            $this->call(CategorySeeder::class);
        }

        $categories = Category::all();

        $recipes = Recipe::factory()
            ->count(18)
            ->state(fn () => [
                'user_id' => $users->random()->id,
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 120)),
            ])
            ->create();

        $recipes->each(function (Recipe $recipe) use ($categories, $users) {
            $assignedCategories = $categories
                ->shuffle()
                ->take(rand(1, min(3, $categories->count())));

            $recipe->categories()->sync($assignedCategories->pluck('id'));

            $reviewers = $users->shuffle()->take(min(rand(2, 7), $users->count()));

            $reviewers->each(function (User $reviewer) use ($recipe) {
                Review::factory()
                    ->for($recipe)
                    ->for($reviewer, 'author')
                    ->state(fn () => [
                        'approved_at' => optional($recipe->published_at)->addDays(rand(1, 21)),
                    ])
                    ->create();
            });

            $stats = $recipe->reviews()
                ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as review_count')
                ->first();

            $recipe->forceFill([
                'average_rating' => round($stats->avg_rating ?? 0, 1),
                'reviews_count' => (int) ($stats->review_count ?? 0),
            ])->saveQuietly();

            $categorySlugs = $assignedCategories->pluck('slug');

            Gallery::factory()
                ->count(rand(1, 3))
                ->state(function () use ($users, $recipe, $categorySlugs) {
                    $extraTags = collect(fake()->words(2))
                        ->map(fn ($tag) => Str::slug($tag, '-'));

                    return [
                        'user_id' => $users->random()->id,
                        'recipe_id' => $recipe->id,
                        'published_at' => $recipe->published_at,
                        'approved_at' => optional($recipe->published_at)->addDays(rand(1, 10)),
                        'tags' => $categorySlugs->merge($extraTags)->unique()->values()->all(),
                    ];
                })
                ->create();
        });

        Gallery::factory()
            ->count(6)
            ->state(function () use ($users, $categories) {
                $categorySlug = optional($categories->random())->slug;
                $extraTags = collect(fake()->words(2))
                    ->map(fn ($tag) => Str::slug($tag, '-'));

                return [
                    'user_id' => $users->random()->id,
                    'tags' => collect([$categorySlug])->filter()->merge($extraTags)->unique()->values()->all(),
                ];
            })
            ->create();

        $users->each(function (User $user) use ($recipes) {
            $saved = $recipes->shuffle()->take(rand(3, min(10, $recipes->count())));
            $user->savedRecipes()->syncWithoutDetaching($saved->pluck('id'));
        });
    }
}
