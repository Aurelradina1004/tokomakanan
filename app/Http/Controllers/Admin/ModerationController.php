<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Review;
use App\Notifications\GalleryModerated;
use App\Notifications\ReviewModerated;
use App\Support\SystemLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ModerationController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-moderation');

        $search = $request->string('search')->trim()->toString();

        $pendingGalleries = Gallery::with(['author', 'recipe'])
            ->pending()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($authorQuery) use ($search) {
                            $authorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'galleries_page')
            ->withQueryString();

        $pendingReviews = Review::with(['author', 'recipe'])
            ->pending()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('comment', 'like', "%{$search}%")
                        ->orWhereHas('author', function ($authorQuery) use ($search) {
                            $authorQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('recipe', function ($recipeQuery) use ($search) {
                            $recipeQuery->where('title', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'reviews_page')
            ->withQueryString();

        $recentGalleryActions = Gallery::with(['author', 'moderator'])
            ->whereNotNull('moderated_by_id')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $recentReviewActions = Review::with(['author', 'moderator', 'recipe'])
            ->whereNotNull('moderated_by_id')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('admin.moderation.index', [
            'pendingGalleries' => $pendingGalleries,
            'pendingReviews' => $pendingReviews,
            'recentGalleryActions' => $recentGalleryActions,
            'recentReviewActions' => $recentReviewActions,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function approveGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $gallery->forceFill([
            'moderation_status' => Gallery::STATUS_APPROVED,
            'moderated_by_id' => $request->user()->id,
            'moderation_notes' => $request->string('notes')->trim()->value() ?: null,
            'is_public' => true,
            'approved_at' => $gallery->approved_at ?? Carbon::now(),
            'published_at' => $gallery->published_at ?? Carbon::now(),
        ])->save();

        $gallery->refresh();
        $gallery->author?->notify(new GalleryModerated($gallery, Gallery::STATUS_APPROVED, $gallery->moderation_notes));
        Log::info('Gallery approved', ['gallery_id' => $gallery->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::info('gallery.approved', [
            'performed_by' => $request->user(),
            'subject' => $gallery,
            'description' => $gallery->moderation_notes,
        ]);

        return back()->with('status', 'Galeri disetujui.');
    }

    public function rejectGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $gallery->forceFill([
            'moderation_status' => Gallery::STATUS_REJECTED,
            'moderated_by_id' => $request->user()->id,
            'moderation_notes' => $request->string('notes')->trim()->value() ?: null,
            'is_public' => false,
            'flagged_at' => Carbon::now(),
        ])->save();

        $gallery->refresh();
        $gallery->author?->notify(new GalleryModerated($gallery, Gallery::STATUS_REJECTED, $gallery->moderation_notes));
        Log::info('Gallery rejected', ['gallery_id' => $gallery->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::warning('gallery.rejected', [
            'performed_by' => $request->user(),
            'subject' => $gallery,
            'description' => $gallery->moderation_notes,
        ]);

        return back()->with('status', 'Galeri ditolak.');
    }

    public function featureGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $gallery->forceFill([
            'featured_at' => Carbon::now(),
            'moderated_by_id' => $request->user()->id,
        ])->save();

        Log::info('Gallery featured', ['gallery_id' => $gallery->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::info('gallery.featured', [
            'performed_by' => $request->user(),
            'subject' => $gallery,
        ]);

        return back()->with('status', 'Galeri ditandai sebagai pilihan editor.');
    }

    public function unfeatureGallery(Request $request, Gallery $gallery): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $gallery->forceFill([
            'featured_at' => null,
            'moderated_by_id' => $request->user()->id,
        ])->save();

        Log::info('Gallery unfeatured', ['gallery_id' => $gallery->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::info('gallery.unfeatured', [
            'performed_by' => $request->user(),
            'subject' => $gallery,
        ]);

        return back()->with('status', 'Galeri dihapus dari pilihan editor.');
    }

    public function approveReview(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $review->forceFill([
            'moderation_status' => Review::STATUS_APPROVED,
            'moderated_by_id' => $request->user()->id,
            'moderation_notes' => $request->string('notes')->trim()->value() ?: null,
            'is_public' => true,
            'approved_at' => $review->approved_at ?? Carbon::now(),
            'hidden_at' => null,
        ])->save();

        $review->refresh();
        $review->author?->notify(new ReviewModerated($review, Review::STATUS_APPROVED, $review->moderation_notes));
        Log::info('Review approved', ['review_id' => $review->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::info('review.approved', [
            'performed_by' => $request->user(),
            'subject' => $review,
            'description' => $review->moderation_notes,
        ]);

        return back()->with('status', 'Review disetujui.');
    }

    public function rejectReview(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $review->forceFill([
            'moderation_status' => Review::STATUS_REJECTED,
            'moderated_by_id' => $request->user()->id,
            'moderation_notes' => $request->string('notes')->trim()->value() ?: null,
            'is_public' => false,
            'flagged_at' => Carbon::now(),
            'hidden_at' => Carbon::now(),
        ])->save();

        $review->refresh();
        $review->author?->notify(new ReviewModerated($review, Review::STATUS_REJECTED, $review->moderation_notes));
        Log::info('Review rejected', ['review_id' => $review->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::warning('review.rejected', [
            'performed_by' => $request->user(),
            'subject' => $review,
            'description' => $review->moderation_notes,
        ]);

        return back()->with('status', 'Review ditolak dan disembunyikan.');
    }

    public function hideReview(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $review->forceFill([
            'is_public' => false,
            'hidden_at' => Carbon::now(),
            'moderated_by_id' => $request->user()->id,
            'moderation_notes' => $request->string('notes')->trim()->value() ?: null,
        ])->save();

        $review->refresh();
        $review->author?->notify(new ReviewModerated($review, Review::STATUS_REJECTED, $review->moderation_notes));
        Log::info('Review hidden', ['review_id' => $review->id, 'moderator_id' => $request->user()->id]);
        SystemLogger::warning('review.hidden', [
            'performed_by' => $request->user(),
            'subject' => $review,
            'description' => $review->moderation_notes,
        ]);

        return back()->with('status', 'Review disembunyikan.');
    }

    public function restoreReview(Request $request, Review $review): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $review->forceFill([
            'is_public' => true,
            'hidden_at' => null,
        ])->save();

        Log::info('Review restored', ['review_id' => $review->id, 'moderator_id' => $request->user()->id ?? null]);
        SystemLogger::info('review.restored', [
            'performed_by' => $request->user(),
            'subject' => $review,
        ]);

        return back()->with('status', 'Review ditampilkan kembali.');
    }

    public function batchGalleries(Request $request): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $data = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:galleries,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $galleries = Gallery::with('author')->whereIn('id', $data['ids'])->get();
        $count = 0;

        foreach ($galleries as $gallery) {
            if ($data['action'] === 'approve') {
                $gallery->forceFill([
                    'moderation_status' => Gallery::STATUS_APPROVED,
                    'moderated_by_id' => $request->user()->id,
                    'moderation_notes' => $data['notes'] ?: null,
                    'is_public' => true,
                    'approved_at' => $gallery->approved_at ?? Carbon::now(),
                    'published_at' => $gallery->published_at ?? Carbon::now(),
                ])->save();

                $gallery->refresh();
                $gallery->author?->notify(new GalleryModerated($gallery, Gallery::STATUS_APPROVED, $gallery->moderation_notes));
                SystemLogger::info('gallery.approved', [
                    'performed_by' => $request->user(),
                    'subject' => $gallery,
                    'description' => $gallery->moderation_notes,
                    'context' => ['batch' => true],
                ]);
            } else {
                $gallery->forceFill([
                    'moderation_status' => Gallery::STATUS_REJECTED,
                    'moderated_by_id' => $request->user()->id,
                    'moderation_notes' => $data['notes'] ?: null,
                    'is_public' => false,
                    'flagged_at' => Carbon::now(),
                ])->save();

                $gallery->refresh();
                $gallery->author?->notify(new GalleryModerated($gallery, Gallery::STATUS_REJECTED, $gallery->moderation_notes));
                SystemLogger::warning('gallery.rejected', [
                    'performed_by' => $request->user(),
                    'subject' => $gallery,
                    'description' => $gallery->moderation_notes,
                    'context' => ['batch' => true],
                ]);
            }

            $count++;
        }

        $message = $data['action'] === 'approve'
            ? "{$count} galeri disetujui."
            : "{$count} galeri ditolak.";

        return back()->with('status', $message);
    }

    public function batchReviews(Request $request): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $data = $request->validate([
            'action' => ['required', 'in:approve,reject,hide,restore'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:reviews,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reviews = Review::with(['author', 'recipe'])->whereIn('id', $data['ids'])->get();
        $count = 0;

        foreach ($reviews as $review) {
            switch ($data['action']) {
                case 'approve':
                    $review->forceFill([
                        'moderation_status' => Review::STATUS_APPROVED,
                        'moderated_by_id' => $request->user()->id,
                        'moderation_notes' => $data['notes'] ?: null,
                        'is_public' => true,
                        'approved_at' => $review->approved_at ?? Carbon::now(),
                        'hidden_at' => null,
                    ])->save();

                    $review->refresh();
                    $review->author?->notify(new ReviewModerated($review, Review::STATUS_APPROVED, $review->moderation_notes));
                    SystemLogger::info('review.approved', [
                        'performed_by' => $request->user(),
                        'subject' => $review,
                        'description' => $review->moderation_notes,
                        'context' => ['batch' => true],
                    ]);
                    break;

                case 'reject':
                    $review->forceFill([
                        'moderation_status' => Review::STATUS_REJECTED,
                        'moderated_by_id' => $request->user()->id,
                        'moderation_notes' => $data['notes'] ?: null,
                        'is_public' => false,
                        'flagged_at' => Carbon::now(),
                        'hidden_at' => Carbon::now(),
                    ])->save();

                    $review->refresh();
                    $review->author?->notify(new ReviewModerated($review, Review::STATUS_REJECTED, $review->moderation_notes));
                    SystemLogger::warning('review.rejected', [
                        'performed_by' => $request->user(),
                        'subject' => $review,
                        'description' => $review->moderation_notes,
                        'context' => ['batch' => true],
                    ]);
                    break;

                case 'hide':
                    $review->forceFill([
                        'is_public' => false,
                        'hidden_at' => Carbon::now(),
                        'moderated_by_id' => $request->user()->id,
                        'moderation_notes' => $data['notes'] ?: null,
                    ])->save();

                    $review->refresh();
                    $review->author?->notify(new ReviewModerated($review, Review::STATUS_REJECTED, $review->moderation_notes));
                    SystemLogger::warning('review.hidden', [
                        'performed_by' => $request->user(),
                        'subject' => $review,
                        'description' => $review->moderation_notes,
                        'context' => ['batch' => true],
                    ]);
                    break;

                case 'restore':
                    $review->forceFill([
                        'is_public' => true,
                        'hidden_at' => null,
                        'moderated_by_id' => $request->user()->id,
                        'moderation_notes' => $data['notes'] ?: null,
                    ])->save();

                    SystemLogger::info('review.restored', [
                        'performed_by' => $request->user(),
                        'subject' => $review,
                        'context' => ['batch' => true],
                    ]);
                    break;
            }

            $count++;
        }

        $messages = [
            'approve' => 'review disetujui',
            'reject' => 'review ditolak',
            'hide' => 'review disembunyikan',
            'restore' => 'review ditampilkan kembali',
        ];

        return back()->with('status', sprintf('%d %s.', $count, $messages[$data['action']]));
    }
}
