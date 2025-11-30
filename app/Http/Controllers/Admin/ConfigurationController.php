<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Models\Setting;
use App\Models\User;
use App\Support\SystemLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConfigurationController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('manage-moderation');

        $settings = Setting::get('site', [
            'featured_recipe_ids' => [],
            'featured_gallery_ids' => [],
        ]);

        $featuredRecipes = Recipe::whereIn('id', $settings['featured_recipe_ids'] ?? [])->get();
        $featuredGalleries = \App\Models\Gallery::whereIn('id', $settings['featured_gallery_ids'] ?? [])->get();

        $candidateRecipes = Recipe::published()->latest()->limit(20)->get();
        $admins = User::where('role', 'admin')->get();
        $members = User::where('role', 'member')->get();

        return view('admin.config.edit', [
            'settings' => $settings,
            'featuredRecipes' => $featuredRecipes,
            'featuredGalleries' => $featuredGalleries,
            'candidateRecipes' => $candidateRecipes,
            'admins' => $admins,
            'members' => $members,
        ]);
    }

    public function updateRoles(Request $request): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $data = $request->validate([
            'make_admin' => ['array'],
            'make_admin.*' => ['integer', 'exists:users,id'],
            'make_member' => ['array'],
            'make_member.*' => ['integer', 'exists:users,id'],
        ]);

        $changes = [];

        if (!empty($data['make_admin'])) {
            User::whereIn('id', $data['make_admin'])->update(['role' => 'admin']);
            $changes[] = 'Promote ' . count($data['make_admin']) . ' member → admin';
        }

        if (!empty($data['make_member'])) {
            User::whereIn('id', $data['make_member'])->update(['role' => 'member']);
            $changes[] = 'Demote ' . count($data['make_member']) . ' admin → member';
        }

        if ($changes) {
            SystemLogger::info('config.roles.updated', [
                'performed_by' => $request->user(),
                'description' => implode(' | ', $changes),
            ]);
        }

        return back()->with('status', 'Perubahan role berhasil disimpan.');
    }

    public function updateFeatured(Request $request): RedirectResponse
    {
        Gate::authorize('manage-moderation');

        $data = $request->validate([
            'featured_recipe_ids' => ['array'],
            'featured_recipe_ids.*' => ['integer', 'exists:recipes,id'],
            'featured_gallery_ids' => ['array'],
            'featured_gallery_ids.*' => ['integer', 'exists:galleries,id'],
        ]);

        Setting::set('site', [
            'featured_recipe_ids' => $data['featured_recipe_ids'] ?? [],
            'featured_gallery_ids' => $data['featured_gallery_ids'] ?? [],
        ]);

        SystemLogger::info('config.featured.updated', [
            'performed_by' => $request->user(),
            'context' => $data,
        ]);

        return back()->with('status', 'Konten unggulan diperbarui.');
    }
}
