<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'category' => $request->string('category')->toString(),
            'sort' => $request->string('sort')->toString() ?: 'latest',
        ];

        $itemsQuery = Gallery::public()
            ->with(['author', 'recipe.categories'])
            ->when($filters['search'], function (Builder $query, string $keyword) {
                $query->where(function (Builder $builder) use ($keyword) {
                    $builder->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('author', fn (Builder $authorQuery) => $authorQuery->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->when($filters['category'], function (Builder $query, string $slug) {
                $query->where(function (Builder $builder) use ($slug) {
                    $builder->whereHas('recipe.categories', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $slug))
                        ->orWhereJsonContains('tags', $slug);
                });
            });

        $itemsQuery = match ($filters['sort']) {
            'popular' => $itemsQuery->orderByDesc('approved_at')->orderByDesc('published_at'),
            'oldest' => $itemsQuery->orderBy('published_at'),
            default => $itemsQuery->orderByDesc('published_at'),
        };

        $items = $itemsQuery->paginate(20)->withQueryString();

        $featured = Gallery::public()
            ->with(['author', 'recipe'])
            ->latest('approved_at')
            ->take(4)
            ->get();

        $categories = Category::active()->get();

        return view('pages.gallery.index', [
            'items' => $items,
            'featuredGalleries' => $featured,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    public function show(Gallery $gallery): View
    {
        abort_unless($gallery->is_public && $gallery->published_at, 404);

        $gallery->load(['author', 'recipe']);

        $gallery->author?->loadCount(['recipes', 'galleries as gallery_items_count', 'followers']);

        $related = Gallery::public()
            ->whereKeyNot($gallery->getKey())
            ->when(is_array($gallery->tags) && $gallery->tags !== [], function (Builder $query) use ($gallery) {
                $tags = array_slice($gallery->tags, 0, 5);

                $query->where(function (Builder $builder) use ($tags) {
                    foreach ($tags as $tag) {
                        $builder->orWhereJsonContains('tags', $tag);
                    }
                });
            })
            ->with(['author', 'recipe'])
            ->limit(6)
            ->get();

        return view('pages.gallery.show', [
            'gallery' => $gallery,
            'related' => $related,
        ]);
    }
}
