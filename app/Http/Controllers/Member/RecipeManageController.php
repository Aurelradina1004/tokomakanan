<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecipeRequest;
use App\Models\Category;
use App\Models\Recipe;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecipeManageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $recipesQuery = $user->recipes();

        $recipes = (clone $recipesQuery)
            ->withCount(['reviews', 'savedBy'])
            ->latest('updated_at')
            ->paginate(12);

        $metricsRecipes = (clone $recipesQuery)
            ->withCount(['reviews', 'savedBy'])
            ->get();

        $totalRecipes = $metricsRecipes->count();
        $publishedRecipes = $metricsRecipes->where('is_published', true)->count();
        $draftRecipes = $metricsRecipes->where('is_published', false)->count();

        $totalViews = $metricsRecipes->sum('view_count');
        $totalSaves = $metricsRecipes->sum('saved_by_count');
        $totalComments = $metricsRecipes->sum('reviews_count');

        $engagementRate = $totalViews > 0
            ? round((($totalSaves + $totalComments) / $totalViews) * 100, 2)
            : 0.0;

        $viewsPerMonth = $this->viewsPerMonth($recipesQuery);

        $stats = [
            'total' => $totalRecipes,
            'published' => $publishedRecipes,
            'drafts' => $draftRecipes,
            'total_views' => $totalViews,
            'total_saves' => $totalSaves,
            'total_comments' => $totalComments,
            'engagement_rate' => $engagementRate,
        ];

        return view('member.recipes.index', [
            'recipes' => $recipes,
            'stats' => $stats,
            'analytics' => [
                'views' => $viewsPerMonth,
            ],
            'categories' => Category::orderByDesc('display_order')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('member.recipes.create', $this->formData());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RecipeRequest $request): RedirectResponse
    {
        $data = $this->mapRequestData($request);

        $recipe = $request->user()->recipes()->create($data['attributes']);
        $recipe->categories()->sync($data['category_ids']);

        return redirect()
            ->route('member.recipes.edit', $recipe)
            ->with('status', 'Resep berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe): View
    {
        $this->authorize('update', $recipe);

        return view('member.recipes.edit',
            array_merge($this->formData(), ['recipe' => $recipe->load('categories')])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        $this->authorize('update', $recipe);

        $data = $this->mapRequestData($request, $recipe);

        $recipe->update($data['attributes']);
        $recipe->categories()->sync($data['category_ids']);

        return redirect()
            ->route('member.recipes.edit', $recipe)
            ->with('status', 'Perubahan resep tersimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Recipe $recipe): RedirectResponse
    {
        $this->authorize('delete', $recipe);

        if ($recipe->cover_image_path) {
            Storage::disk('public')->delete($recipe->cover_image_path);
        }

        $recipe->categories()->detach();
        $recipe->delete();

        return redirect()
            ->route('member.recipes.index')
            ->with('status', 'Resep berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderByDesc('display_order')->orderBy('name')->get(),
            'difficulties' => [
                'easy' => 'Mudah',
                'medium' => 'Sedang',
                'hard' => 'Sulit',
            ],
        ];
    }

    private function mapRequestData(RecipeRequest $request, ?Recipe $recipe = null): array
    {
        $validated = $request->validated();

        $coverPath = $recipe?->cover_image_path;
        if ($request->hasFile('cover_image')) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('recipes/covers', 'public');
        }

        $slug = $validated['slug'] ?? null;
        if (! $slug) {
            $slug = Str::slug($validated['title']);
        }

        $isPublished = (bool) ($validated['is_published'] ?? false);
        $publishedAt = $isPublished
            ? ($validated['published_at'] ?? ($recipe?->published_at ?? now()))
            : null;

        $totalTime = $validated['total_time_minutes'] ?? null;
        if (! $totalTime) {
            $totalTime = collect([
                $validated['prep_time_minutes'] ?? 0,
                $validated['cook_time_minutes'] ?? 0,
                $validated['additional_time_minutes'] ?? 0,
            ])->filter()->sum() ?: null;
        }

        $attributes = array_merge(
            collect($validated)
                ->except(['cover_image', 'category_ids', 'slug', 'is_published', 'published_at'])
                ->toArray(),
            [
                'slug' => $slug,
                'cover_image_path' => $coverPath,
                'is_published' => $isPublished,
                'published_at' => $publishedAt,
                'total_time_minutes' => $totalTime,
            ]
        );

        return [
            'attributes' => $attributes,
            'category_ids' => $validated['category_ids'],
        ];
    }

    private function viewsPerMonth($recipesQuery): array
    {
        $months = collect(range(0, 5))->map(fn (int $index) => Carbon::now()->subMonths(5 - $index)->startOfMonth());

        $raw = (clone $recipesQuery)
            ->selectRaw('DATE_FORMAT(published_at, "%Y-%m") as label, SUM(view_count) as total_views')
            ->whereNotNull('published_at')
            ->where('published_at', '>=', $months->first()->startOfMonth())
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->pluck('total_views', 'label');

        $labels = [];
        $data = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $labels[] = $month->translatedFormat('M Y');
            $data[] = (int) ($raw[$key] ?? 0);
        }

        return [
            'labels' => $labels,
            'dataset' => $data,
        ];
    }
}
