<?php

namespace App\Http\Controllers;

use App\Support\Notifications\NotificationPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $presented = NotificationPresenter::presentCollection($notifications->items());

        return view('notifications.index', [
            'notifications' => $notifications,
            'presentedNotifications' => $presented,
        ]);
    }

    public function feed(Request $request): JsonResponse
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->limit(8)
            ->get();

        return response()->json([
            'data' => NotificationPresenter::presentCollection($notifications),
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }
}
