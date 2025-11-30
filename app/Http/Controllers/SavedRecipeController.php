<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SavedRecipeController extends Controller
{
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        abort_unless($recipe->is_published && $recipe->published_at, 404);

        $request->user()?->savedRecipes()->syncWithoutDetaching([$recipe->id]);

        return back()->with('status', 'Resep disimpan ke koleksi kamu.');
    }

    public function destroy(Request $request, Recipe $recipe): RedirectResponse
    {
        abort_unless($recipe->is_published && $recipe->published_at, 404);

        $request->user()?->savedRecipes()->detach($recipe->id);

        return back()->with('status', 'Resep dihapus dari koleksi kamu.');
    }
}
