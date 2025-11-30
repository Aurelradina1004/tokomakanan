<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Recipe;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestRecipes = Recipe::published()
            ->with(['author', 'categories'])
            ->latest('published_at')
            ->limit(6)
            ->get();

        $popularCategories = Category::active()
            ->withCount('recipes')
            ->orderByDesc('recipes_count')
            ->limit(6)
            ->get();

        $galleryItems = Gallery::public()
            ->with(['author', 'recipe'])
            ->latest('published_at')
            ->limit(8)
            ->get();

        $communityMembers = User::query()
            ->where('status', 'active')
            ->latest('created_at')
            ->limit(6)
            ->get();

        $testimonials = Gallery::public()
            ->with(['author'])
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(function (Gallery $gallery): array {
                return [
                    'quote' => $gallery->description ?? 'Komunitas ini memberi inspirasi baru setiap hari! 🎂',
                    'user' => $gallery->author,
                    'meta' => [
                        'member_since' => optional($gallery->author?->created_at)->translatedFormat('F Y') ?? 'Anggota komunitas',
                    ],
                ];
            });

        $stats = [
            'total_recipes' => Recipe::published()->count(),
            'new_recipes_week' => Recipe::published()->where('published_at', '>=', now()->subDays(7))->count(),
            'total_members' => User::count(),
            'community_creations' => Gallery::public()->count(),
        ];

        $settings = Setting::get('site', [
            'featured_recipe_ids' => [],
            'featured_gallery_ids' => [],
        ]);

        $featuredRecipe = null;
        if (!empty($settings['featured_recipe_ids'])) {
            $featuredRecipe = Recipe::published()
                ->with(['author'])
                ->whereIn('id', $settings['featured_recipe_ids'])
                ->first();
        }

        $featuredGalleries = [];
        if (!empty($settings['featured_gallery_ids'])) {
            $featuredGalleries = Gallery::public()
                ->with(['author', 'recipe'])
                ->whereIn('id', $settings['featured_gallery_ids'])
                ->get();
        }

        return view('pages.home.index', [
            'latestRecipes' => $latestRecipes,
            'popularCategories' => $popularCategories,
            'galleryItems' => $galleryItems,
            'stats' => $stats,
            'featuredRecipe' => $featuredRecipe,
            'featuredGalleries' => $featuredGalleries,
            'communityMembers' => $communityMembers,
            'testimonials' => $testimonials,
        ]);
    }
}
