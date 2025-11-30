<?php

namespace App\Providers;

use App\Models\Gallery;
use App\Models\Review;
use App\Support\Notifications\NotificationPresenter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.site-navigation', 'layouts.navigation'], function ($view) {
            $user = Auth::user();

            if (! $user) {
                $view->with([
                    'notifications' => [],
                    'notificationPayload' => [],
                    'unreadNotificationsCount' => 0,
                    'notificationsEndpoint' => null,
                    'pendingModerationCount' => 0,
                ]);

                return;
            }

            $pendingModerationCount = 0;

            if ($user->can('manage-moderation')) {
                $pendingModerationCount = Gallery::pending()->count() + Review::pending()->count();
            }

            $notifications = $user->notifications()
                ->latest()
                ->limit(8)
                ->get()
                ->pipe(fn ($collection) => NotificationPresenter::presentCollection($collection));

            $view->with([
                'notifications' => collect($notifications)->map(fn ($item) => (object) $item)->all(),
                'notificationPayload' => $notifications,
                'unreadNotificationsCount' => $user->unreadNotifications()->count(),
                'notificationsEndpoint' => Route::has('notifications.feed') ? route('notifications.feed') : null,
                'pendingModerationCount' => $pendingModerationCount,
            ]);
        });
    }
}
