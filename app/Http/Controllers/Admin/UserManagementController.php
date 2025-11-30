<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\SystemLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-users');

        $filters = [
            'search' => $request->string('search')->toString(),
            'role' => $request->string('role')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        $usersQuery = User::query()
            ->withCount(['recipes', 'reviews', 'galleries']);

        if ($filters['search']) {
            $usersQuery->where(function ($query) use ($filters) {
                $query->where('name', 'like', "%{$filters['search']}%")
                    ->orWhere('email', 'like', "%{$filters['search']}%")
                    ->orWhere('username', 'like', "%{$filters['search']}%")
                    ->orWhere('instagram_handle', 'like', "%{$filters['search']}%");
            });
        }

        if ($filters['role']) {
            $usersQuery->where('role', $filters['role']);
        }

        if ($filters['status']) {
            $usersQuery->where('status', $filters['status']);
        }

        $users = $usersQuery
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'banned' => User::where('status', 'banned')->count(),
            'newThisWeek' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $filters,
            'stats' => $stats,
        ]);
    }

    public function show(User $user): View
    {
        Gate::authorize('manage-users');

        $user->loadCount(['recipes', 'reviews', 'galleries']);
        $recentRecipes = $user->recipes()->latest()->limit(5)->get(['id', 'title', 'is_published', 'updated_at']);
        $recentReviews = $user->reviews()->latest()->limit(5)->get(['id', 'rating', 'comment', 'moderation_status', 'created_at']);
        $recentGalleries = $user->galleries()->latest()->limit(5)->get(['id', 'title', 'moderation_status', 'created_at']);

        return view('admin.users.show', [
            'user' => $user,
            'recentRecipes' => $recentRecipes,
            'recentReviews' => $recentReviews,
            'recentGalleries' => $recentGalleries,
        ]);
    }

    public function ban(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        if ($user->isAdmin()) {
            return back()->with('error', 'Tidak dapat memblokir akun admin.');
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->forceFill([
            'status' => 'banned',
            'banned_at' => now(),
            'banned_reason' => $data['reason'] ?: 'Diblokir oleh admin',
            'banned_by_id' => $request->user()->id,
        ])->save();

        SystemLogger::warning('user.banned', [
            'performed_by' => $request->user(),
            'subject' => $user,
            'description' => $data['reason'] ?: null,
            'context' => [
                'reason' => $data['reason'],
            ],
        ]);

        return back()->with('status', 'User berhasil diblokir.');
    }

    public function unban(User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        $user->forceFill([
            'status' => 'active',
            'banned_at' => null,
            'banned_reason' => null,
            'banned_by_id' => null,
        ])->save();

        SystemLogger::info('user.unbanned', [
            'performed_by' => $request->user(),
            'subject' => $user,
        ]);

        return back()->with('status', 'User diaktifkan kembali.');
    }

    public function resetPassword(User $user): RedirectResponse
    {
        Gate::authorize('manage-users');

        Password::sendResetLink(['email' => $user->email]);

        SystemLogger::info('user.password.reset.sent', [
            'performed_by' => request()->user(),
            'subject' => $user,
        ]);

        return back()->with('status', 'Link reset password telah dikirim ke email user.');
    }
}
