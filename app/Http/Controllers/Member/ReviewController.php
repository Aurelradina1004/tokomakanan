<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Notifications\ReviewReplied;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $reviewsQuery = Review::query()
            ->with(['author', 'recipe'])
            ->whereHas('recipe', fn ($query) => $query->where('user_id', $user->id));

        $reviews = (clone $reviewsQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => $reviewsQuery->count(),
            'with_reply' => (clone $reviewsQuery)->whereNotNull('author_reply')->count(),
            'without_reply' => (clone $reviewsQuery)->whereNull('author_reply')->count(),
            'average_rating' => round((clone $reviewsQuery)->avg('rating') ?? 0, 2),
        ];

        return view('member.reviews.index', [
            'reviews' => $reviews,
            'stats' => $stats,
        ]);
    }

    public function reply(Request $request, Review $review): RedirectResponse
    {
        $review->loadMissing('recipe', 'author');

        if ($review->recipe->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:2000'],
        ]);

        $review->update([
            'author_reply' => $validated['reply'],
            'author_replied_at' => now(),
        ]);

        if ($review->author) {
            $review->author->notify(new ReviewReplied($review));
        }

        return back()->with('status', 'Balasan berhasil dikirim.');
    }
}
