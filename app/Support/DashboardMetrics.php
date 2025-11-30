<?php

namespace App\Support;

use App\Models\Gallery;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardMetrics
{
    public static function gather(): array
    {
        $now = Carbon::now();
        $lastSevenDays = $now->copy()->subDays(7);
        $growthStart = $now->copy()->subWeeks(7)->startOfWeek();

        $usersTotal = User::count();
        $usersByRole = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->pluck('total', 'role');
        $newUsers = User::where('created_at', '>=', $lastSevenDays)->count();
        $retainedUsers = User::whereNotNull('last_login_at')
            ->where('last_login_at', '>=', $lastSevenDays)
            ->count();
        $retentionRate = $usersTotal > 0 ? round(($retainedUsers / $usersTotal) * 100, 1) : 0.0;

        $recipesTotal = Recipe::count();
        $recipesPublished = Recipe::where('is_published', true)->count();
        $recipesDraft = $recipesTotal - $recipesPublished;
        $totalViews = Recipe::sum('view_count');
        $avgRating = Recipe::where('reviews_count', '>', 0)->avg('average_rating');
        $topRecipes = Recipe::published()
            ->orderByDesc('view_count')
            ->limit(5)
            ->get(['id', 'title', 'view_count', 'average_rating']);

        $galleryCounts = Gallery::select('moderation_status', DB::raw('count(*) as total'))
            ->groupBy('moderation_status')
            ->pluck('total', 'moderation_status');
        $reviewCounts = Review::select('moderation_status', DB::raw('count(*) as total'))
            ->groupBy('moderation_status')
            ->pluck('total', 'moderation_status');
        $featuredGalleryCount = Gallery::whereNotNull('featured_at')->count();

        $pendingGalleries = Gallery::pending()->count();
        $pendingReviews = Review::pending()->count();

        $latePendingGalleries = Gallery::pending()
            ->where('created_at', '<=', $now->copy()->subDays(2))
            ->latest()
            ->limit(5)
            ->get();

        $latePendingReviews = Review::pending()
            ->where('created_at', '<=', $now->copy()->subDays(2))
            ->latest()
            ->limit(5)
            ->get();

        $recentModeration = Gallery::with(['author', 'moderator'])
            ->whereNotNull('moderated_by_id')
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->merge(Review::with(['author', 'moderator', 'recipe'])
                ->whereNotNull('moderated_by_id')
                ->latest('updated_at')
                ->limit(5)
                ->get())
            ->sortByDesc('updated_at')
            ->values();

        $recentRecipes = Recipe::latest()->limit(5)->get(['id', 'title', 'is_published', 'created_at']);

        $weeks = collect(range(0, 7))->map(fn (int $offset) => $growthStart->copy()->addWeeks($offset))->values();

        $weeklyUserGrowth = User::selectRaw('DATE(created_at) - INTERVAL WEEKDAY(created_at) DAY AS week_start, COUNT(*) as total')
            ->where('created_at', '>=', $growthStart)
            ->groupBy('week_start')
            ->pluck('total', 'week_start');

        $weeklyRecipeGrowth = Recipe::selectRaw('DATE(created_at) - INTERVAL WEEKDAY(created_at) DAY AS week_start, COUNT(*) as total')
            ->where('created_at', '>=', $growthStart)
            ->groupBy('week_start')
            ->pluck('total', 'week_start');

        $growthLabels = $weeks->map(fn (Carbon $week) => $week->format('d M'));
        $userGrowthData = $weeks->map(fn (Carbon $week) => (int) ($weeklyUserGrowth[$week->format('Y-m-d')] ?? 0));
        $recipeGrowthData = $weeks->map(fn (Carbon $week) => (int) ($weeklyRecipeGrowth[$week->format('Y-m-d')] ?? 0));

        $userCountries = User::whereNotNull('country_code')
            ->selectRaw('UPPER(country_code) as code, COUNT(*) as total')
            ->groupBy('code')
            ->orderByDesc('total')
            ->get();

        $topCountries = $userCountries->take(10);

        return compact(
            'usersTotal',
            'usersByRole',
            'newUsers',
            'retainedUsers',
            'retentionRate',
            'recipesTotal',
            'recipesPublished',
            'recipesDraft',
            'totalViews',
            'avgRating',
            'topRecipes',
            'galleryCounts',
            'reviewCounts',
            'featuredGalleryCount',
            'pendingGalleries',
            'pendingReviews',
            'latePendingGalleries',
            'latePendingReviews',
            'recentModeration',
            'recentRecipes',
            'growthLabels',
            'userGrowthData',
            'recipeGrowthData',
            'userCountries',
            'topCountries'
        );
    }
}
