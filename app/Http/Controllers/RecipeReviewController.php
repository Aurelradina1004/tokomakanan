<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RecipeReviewController extends Controller
{
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'min:10'],
        ]);

        $review = $recipe->reviews()->firstOrNew([
            'user_id' => $user->id,
        ]);

        $review->forceFill([
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_public' => false,
            'moderation_status' => Review::STATUS_PENDING,
            'approved_at' => null,
            'flagged_at' => null,
            'hidden_at' => null,
            'author_reply' => null,
            'author_replied_at' => null,
        ]);

        $review->save();

        $this->refreshRecipeMetrics($recipe);

        return back()->with('status', 'Ulasan berhasil dikirim dan menunggu moderasi.');
    }

    public function destroy(Request $request, Recipe $recipe, Review $review): RedirectResponse
    {
        abort_if($review->user_id !== $request->user()->id, 403);

        abort_if($review->recipe_id !== $recipe->id, 404);

        $review->delete();

        $this->refreshRecipeMetrics($recipe);

        return back()->with('status', 'Ulasan berhasil dihapus.');
    }

    private function refreshRecipeMetrics(Recipe $recipe): void
    {
        $visibleReviews = $recipe->reviews()
            ->visible()
            ->select(['rating'])
            ->get();

        $recipe->forceFill([
            'reviews_count' => $visibleReviews->count(),
            'average_rating' => $visibleReviews->avg('rating') ? round($visibleReviews->avg('rating'), 1) : 0,
        ])->save();
    }
}
