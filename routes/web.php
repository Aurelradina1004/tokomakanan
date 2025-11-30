<?php

use App\Http\Controllers\Admin\ConfigurationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SystemLogController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Member\RecipeManageController;
use App\Http\Controllers\Member\ReviewController as MemberReviewController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RecipeReviewController;
use App\Http\Controllers\SavedRecipeController;
use App\Models\Gallery;
use App\Models\Review;
use App\Support\Notifications\NotificationPresenter;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/about', 'pages.about.index')->name('about');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/{recipe:slug}', [RecipeController::class, 'show'])->name('recipes.show');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery:slug}', [GalleryController::class, 'show'])->name('gallery.show');

Route::get('/dashboard', function () {
    $user = request()->user();

    $recipesQuery = $user->recipes()->withCount(['reviews', 'savedBy']);
    $recipes = (clone $recipesQuery)->get();

    $stats = [
        'total' => $recipes->count(),
        'published' => $recipes->where('is_published', true)->count(),
        'drafts' => $recipes->where('is_published', false)->count(),
        'total_views' => $recipes->sum('view_count'),
        'total_saves' => $recipes->sum('saved_by_count'),
        'total_comments' => $recipes->sum('reviews_count'),
        'average_rating' => round($recipes->avg('average_rating') ?? 0, 1),
    ];
    $stats['engagement_rate'] = $stats['total_views'] > 0
        ? round((($stats['total_saves'] + $stats['total_comments']) / $stats['total_views']) * 100, 1)
        : 0.0;

    $recentRecipes = (clone $recipesQuery)->latest('updated_at')->limit(4)->get();
    $topRecipes = (clone $recipesQuery)->orderByDesc('view_count')->limit(4)->get();

    $months = collect(range(0, 5))->map(fn (int $index) => Carbon::now()->subMonths(5 - $index)->startOfMonth());
    $rawViews = $user->recipes()
        ->selectRaw('DATE_FORMAT(published_at, "%Y-%m") as label, SUM(view_count) as total_views')
        ->whereNotNull('published_at')
        ->where('published_at', '>=', $months->first())
        ->groupBy('label')
        ->orderBy('label')
        ->pluck('total_views', 'label');

    $viewsPerMonth = [
        'labels' => $months->map(fn (Carbon $month) => $month->isoFormat('MMM YY'))->values(),
        'dataset' => $months->map(fn (Carbon $month) => (int) ($rawViews[$month->format('Y-m')] ?? 0))->values(),
    ];

    $notifications = $user->notifications()->latest()->limit(5)->get();
    $presentedNotifications = NotificationPresenter::presentCollection($notifications);

    $adminSnapshot = null;
    if ($user->can('manage-moderation')) {
        $adminSnapshot = [
            'pending_galleries' => Gallery::pending()->count(),
            'pending_reviews' => Review::pending()->count(),
        ];
    }

    return view('dashboard', [
        'stats' => $stats,
        'recentRecipes' => $recentRecipes,
        'topRecipes' => $topRecipes,
        'viewsPerMonth' => $viewsPerMonth,
        'notifications' => $presentedNotifications,
        'adminSnapshot' => $adminSnapshot,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');

    Route::post('/recipes/{recipe:slug}/save', [SavedRecipeController::class, 'store'])->name('recipes.save');
    Route::delete('/recipes/{recipe:slug}/save', [SavedRecipeController::class, 'destroy'])->name('recipes.unsave');
    Route::post('/recipes/{recipe:slug}/reviews', [RecipeReviewController::class, 'store'])->name('recipes.reviews.store');
    Route::delete('/recipes/{recipe:slug}/reviews/{review}', [RecipeReviewController::class, 'destroy'])->name('recipes.reviews.destroy');

    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('users.follow');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('users.unfollow');

    Route::prefix('member')->name('member.')->group(function () {
        Route::resource('recipes', RecipeManageController::class)->except('show');
        Route::get('reviews', [MemberReviewController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{review}/reply', [MemberReviewController::class, 'reply'])->name('reviews.reply');
    });

    Route::prefix('admin')->name('admin.')->middleware('can:manage-moderation')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::get('dashboard/export/csv', [DashboardController::class, 'exportCsv'])->name('dashboard.export.csv');
        Route::get('dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');
        Route::middleware('can:manage-users')->group(function () {
            Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
            Route::get('users/{user}', [UserManagementController::class, 'show'])->name('users.show');
            Route::post('users/{user}/ban', [UserManagementController::class, 'ban'])->name('users.ban');
            Route::post('users/{user}/unban', [UserManagementController::class, 'unban'])->name('users.unban');
            Route::post('users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('users.reset-password');
            Route::get('logs', SystemLogController::class)->name('logs.index');
            Route::get('configuration', [ConfigurationController::class, 'edit'])->name('configuration.edit');
            Route::post('configuration/roles', [ConfigurationController::class, 'updateRoles'])->name('configuration.roles');
            Route::post('configuration/featured', [ConfigurationController::class, 'updateFeatured'])->name('configuration.featured');
        });
        Route::get('moderation', [\App\Http\Controllers\Admin\ModerationController::class, 'index'])->name('moderation.index');
        Route::post('moderation/galleries/batch', [\App\Http\Controllers\Admin\ModerationController::class, 'batchGalleries'])->name('moderation.batch-galleries');
        Route::post('moderation/galleries/{gallery}/approve', [\App\Http\Controllers\Admin\ModerationController::class, 'approveGallery'])->name('moderation.galleries.approve');
        Route::post('moderation/galleries/{gallery}/reject', [\App\Http\Controllers\Admin\ModerationController::class, 'rejectGallery'])->name('moderation.galleries.reject');
        Route::post('moderation/galleries/{gallery}/feature', [\App\Http\Controllers\Admin\ModerationController::class, 'featureGallery'])->name('moderation.galleries.feature');
        Route::delete('moderation/galleries/{gallery}/feature', [\App\Http\Controllers\Admin\ModerationController::class, 'unfeatureGallery'])->name('moderation.galleries.unfeature');
        Route::post('moderation/reviews/batch', [\App\Http\Controllers\Admin\ModerationController::class, 'batchReviews'])->name('moderation.batch-reviews');
        Route::post('moderation/reviews/{review}/approve', [\App\Http\Controllers\Admin\ModerationController::class, 'approveReview'])->name('moderation.reviews.approve');
        Route::post('moderation/reviews/{review}/reject', [\App\Http\Controllers\Admin\ModerationController::class, 'rejectReview'])->name('moderation.reviews.reject');
        Route::post('moderation/reviews/{review}/hide', [\App\Http\Controllers\Admin\ModerationController::class, 'hideReview'])->name('moderation.reviews.hide');
        Route::post('moderation/reviews/{review}/restore', [\App\Http\Controllers\Admin\ModerationController::class, 'restoreReview'])->name('moderation.reviews.restore');
    });
});

require __DIR__.'/auth.php';
