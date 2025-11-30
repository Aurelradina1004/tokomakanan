<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        CategorySeeder::seedDefaults();
    }

    public function test_member_can_create_recipe(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'member']);
        $categories = Category::limit(2)->pluck('id')->all();
        $publishAt = Carbon::now()->addDay();

        $response = $this->actingAs($user)->post(route('member.recipes.store'), [
            'title' => 'Cheesecake Stroberi',
            'slug' => '',
            'subtitle' => 'Lembut dan segar',
            'summary' => 'Dessert favorit keluarga.',
            'difficulty' => 'medium',
            'prep_time_minutes' => 20,
            'cook_time_minutes' => 30,
            'additional_time_minutes' => 10,
            'servings' => 6,
            'calories_per_serving' => 320,
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            'ingredients' => "Cream cheese\nStrawberry",
            'instructions' => "Campur bahan\nPanggang",
            'tips' => 'Gunakan buah segar.',
            'is_published' => true,
            'published_at' => $publishAt->format('Y-m-d\TH:i'),
            'category_ids' => $categories,
        ]);

        $response->assertRedirect();

        $recipe = Recipe::first();
        $this->assertNotNull($recipe);
        $this->assertEquals($user->id, $recipe->user_id);
        $this->assertTrue($recipe->is_published);
        $this->assertEquals($publishAt->format('Y-m-d H:i:00'), $recipe->published_at?->format('Y-m-d H:i:00'));
        $this->assertSame($categories, $recipe->categories()->pluck('categories.id')->sort()->values()->all());
        Storage::disk('public')->assertExists($recipe->cover_image_path);
    }

    public function test_member_can_update_recipe(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'member']);
        $initialCover = 'recipes/covers/old.jpg';
        Storage::disk('public')->put($initialCover, 'old-file');

        $recipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'cover_image_path' => $initialCover,
            'is_published' => false,
            'published_at' => null,
        ]);

        $newCategories = Category::pluck('id')->take(3)->all();
        $newPublish = Carbon::now()->addDays(2);

        $response = $this->actingAs($user)->put(route('member.recipes.update', $recipe), [
            'title' => 'Brownies Matcha',
            'slug' => $recipe->slug,
            'subtitle' => 'Paduan cokelat dan matcha',
            'summary' => 'Brownies moist dengan aroma matcha.',
            'difficulty' => 'hard',
            'prep_time_minutes' => 25,
            'cook_time_minutes' => 40,
            'additional_time_minutes' => 5,
            'servings' => 8,
            'calories_per_serving' => 280,
            'cover_image' => UploadedFile::fake()->image('new-cover.jpg'),
            'ingredients' => "Cokelat\nMatcha\nTelur",
            'instructions' => "Lelehkan cokelat\nCampur semua bahan\nPanggang",
            'tips' => 'Jangan overbake.',
            'is_published' => true,
            'published_at' => $newPublish->format('Y-m-d\TH:i'),
            'category_ids' => $newCategories,
        ]);

        $response->assertRedirect();

        $recipe->refresh();

        $this->assertEquals('Brownies Matcha', $recipe->title);
        $this->assertTrue($recipe->is_published);
        $this->assertEquals($newPublish->format('Y-m-d H:i:00'), $recipe->published_at?->format('Y-m-d H:i:00'));
        $expected = collect($newCategories)->sort()->values()->all();
        $actual = $recipe->categories()->pluck('categories.id')->sort()->values()->all();
        $this->assertSame($expected, $actual);

        Storage::disk('public')->assertMissing($initialCover);
        Storage::disk('public')->assertExists($recipe->cover_image_path);
    }

    public function test_member_can_delete_recipe(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'member']);
        $coverPath = 'recipes/covers/to-delete.jpg';
        Storage::disk('public')->put($coverPath, 'cover');

        $recipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'cover_image_path' => $coverPath,
        ]);
        $categoryIds = Category::pluck('id')->take(2)->all();
        $recipe->categories()->sync($categoryIds);

        $response = $this->actingAs($user)->delete(route('member.recipes.destroy', $recipe));
        $response->assertRedirect(route('member.recipes.index'));

        $this->assertDatabaseMissing('recipes', ['id' => $recipe->id]);
        $this->assertDatabaseMissing('category_recipe', ['recipe_id' => $recipe->id]);
        Storage::disk('public')->assertMissing($coverPath);
    }

    public function test_authenticated_user_can_save_and_unsave_recipe(): void
    {
        $author = User::factory()->create(['role' => 'member']);
        $user = User::factory()->create(['role' => 'member']);
        $recipe = Recipe::factory()->create([
            'user_id' => $author->id,
            'is_published' => true,
            'published_at' => Carbon::now()->subDay(),
        ]);

        $saveResponse = $this->actingAs($user)->post(route('recipes.save', $recipe));
        $saveResponse->assertRedirect();
        $this->assertDatabaseHas('saved_recipes', [
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
        ]);

        $unsaveResponse = $this->actingAs($user)->delete(route('recipes.unsave', $recipe));
        $unsaveResponse->assertRedirect();
        $this->assertDatabaseMissing('saved_recipes', [
            'user_id' => $user->id,
            'recipe_id' => $recipe->id,
        ]);
    }
}
