<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'difficulty' => $request->string('difficulty')->toString(),
            'category' => $request->string('category')->toString(),
            'duration' => $request->string('duration')->toString(),
            'sort' => $request->string('sort')->toString() ?: 'latest',
        ];

        $recipesQuery = Recipe::published()
            ->with(['author', 'categories'])
            ->when($filters['search'], fn (Builder $query, $value) => $query->search($value))
            ->when($filters['difficulty'], fn (Builder $query, $value) => $query->difficulty($value))
            ->when($filters['category'], function (Builder $query, string $slug) {
                $query->whereHas('categories', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $slug));
            })
            ->when($filters['duration'], function (Builder $query, string $duration) {
                [$min, $max] = $this->durationBounds($duration);

                if ($min !== null) {
                    $query->where('total_time_minutes', '>=', $min);
                }

                if ($max !== null) {
                    $query->where('total_time_minutes', '<=', $max);
                }
            });

        $recipesQuery = match ($filters['sort']) {
            'popular' => $recipesQuery->orderByDesc('view_count'),
            'rating' => $recipesQuery->orderByDesc('average_rating'),
            'easiest' => $recipesQuery->orderBy('difficulty'),
            'quickest' => $recipesQuery->orderBy('total_time_minutes'),
            default => $recipesQuery->orderByDesc('published_at'),
        };

        $recipes = $recipesQuery->paginate(12)->withQueryString();

        $categories = Category::active()->get();

        return view('pages.recipes.index', [
            'recipes' => $recipes,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function show(Recipe $recipe): View
    {
        abort_unless($recipe->is_published && $recipe->published_at, 404);

        $recipe->load([
            'author',
            'categories',
            'galleries' => fn ($query) => $query->public()->limit(8),
            'reviews' => fn ($query) => $query->visible()->with('author')->latest(),
            'savedBy',
        ]);

        $recipe->loadCount('savedBy as saves_count');

        $relatedRecipes = Recipe::published()
            ->whereKeyNot($recipe->getKey())
            ->whereHas('categories', fn (Builder $query) => $query->whereIn('categories.id', $recipe->categories->pluck('id')))
            ->with(['author', 'categories'])
            ->limit(4)
            ->get();

        $currentUserId = auth()->id();
        $reviewsQuery = $recipe->reviews()
            ->with('author')
            ->latest();

        if ($currentUserId) {
            $reviewsQuery->where(function (Builder $query) use ($currentUserId) {
                $query->where('is_public', true)
                    ->orWhere('user_id', $currentUserId);
            });
        } else {
            $reviewsQuery->where('is_public', true);
        }

        $reviews = $reviewsQuery->paginate(5)->withQueryString();

        return view('pages.recipes.show', [
            'recipe' => $recipe,
            'relatedRecipes' => $relatedRecipes,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Determine minimum and maximum duration bounds (in minutes).
     */
    private function durationBounds(string $duration): array
    {
        return match ($duration) {
            'short' => [null, 30],
            'medium' => [30, 60],
            'long' => [60, null],
            default => [null, null],
        };
    }
}
