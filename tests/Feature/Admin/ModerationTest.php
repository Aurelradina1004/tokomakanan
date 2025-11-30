<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use App\Notifications\GalleryModerated;
use App\Notifications\ReviewModerated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_admin_can_approve_gallery(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $gallery = Gallery::factory()->pending()->state(['user_id' => $author->id])->create();

        $response = $this->from(route('admin.moderation.index'))
            ->actingAs($admin)
            ->post(route('admin.moderation.galleries.approve', $gallery), [
                'notes' => 'Mantap, layak tampil publik.',
            ]);

        $response->assertRedirect(route('admin.moderation.index'))
            ->assertSessionHas('status', 'Galeri disetujui.');

        $gallery->refresh();

        $this->assertEquals(Gallery::STATUS_APPROVED, $gallery->moderation_status);
        $this->assertEquals($admin->id, $gallery->moderated_by_id);
        $this->assertTrue($gallery->is_public);
        $this->assertNotNull($gallery->approved_at);
        $this->assertNotNull($gallery->published_at);

        Notification::assertSentTo($author, GalleryModerated::class, function (GalleryModerated $notification) use ($gallery) {
            return $notification->toArray($gallery->author)['status'] === Gallery::STATUS_APPROVED;
        });
    }

    public function test_admin_can_reject_gallery(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $gallery = Gallery::factory()->pending()->state(['user_id' => $author->id])->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.moderation.galleries.reject', $gallery), [
                'notes' => 'Foto buram, mohon unggah ulang.',
            ]);

        $response->assertRedirect()
            ->assertSessionHas('status', 'Galeri ditolak.');

        $gallery->refresh();
        $this->assertEquals(Gallery::STATUS_REJECTED, $gallery->moderation_status);
        $this->assertFalse($gallery->is_public);
        $this->assertNotNull($gallery->flagged_at);
        $this->assertEquals('Foto buram, mohon unggah ulang.', $gallery->moderation_notes);

        Notification::assertSentTo($author, GalleryModerated::class, function (GalleryModerated $notification) {
            $data = $notification->toArray(new User());

            return $data['status'] === Gallery::STATUS_REJECTED;
        });
    }

    public function test_admin_can_feature_and_unfeature_gallery(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $gallery = Gallery::factory()->state([
            'moderation_status' => Gallery::STATUS_APPROVED,
        ])->create();

        $featureResponse = $this->actingAs($admin)
            ->post(route('admin.moderation.galleries.feature', $gallery));

        $featureResponse->assertRedirect();
        $gallery->refresh();
        $this->assertNotNull($gallery->featured_at);

        $unfeatureResponse = $this->actingAs($admin)
            ->delete(route('admin.moderation.galleries.unfeature', $gallery));

        $unfeatureResponse->assertRedirect();
        $gallery->refresh();
        $this->assertNull($gallery->featured_at);
    }

    public function test_admin_can_approve_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $review = Review::factory()->pending()->state([
            'user_id' => $author->id,
            'recipe_id' => $recipe->id,
        ])->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.moderation.reviews.approve', $review), [
                'notes' => 'Terima kasih atas ulasannya!',
            ]);

        $response->assertRedirect();

        $review->refresh();
        $this->assertEquals(Review::STATUS_APPROVED, $review->moderation_status);
        $this->assertTrue($review->is_public);
        $this->assertNotNull($review->approved_at);
        $this->assertNull($review->hidden_at);

        Notification::assertSentTo($author, ReviewModerated::class, function (ReviewModerated $notification) use ($review) {
            $payload = $notification->toArray($review->author);

            return $payload['status'] === Review::STATUS_APPROVED;
        });
    }

    public function test_admin_can_reject_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $recipe = Recipe::factory()->create();
        $review = Review::factory()->pending()->state([
            'user_id' => $author->id,
            'recipe_id' => $recipe->id,
        ])->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.moderation.reviews.reject', $review), [
                'notes' => 'Bahasa kurang sopan.',
            ]);

        $response->assertRedirect();

        $review->refresh();
        $this->assertEquals(Review::STATUS_REJECTED, $review->moderation_status);
        $this->assertFalse($review->is_public);
        $this->assertNotNull($review->flagged_at);
        $this->assertNotNull($review->hidden_at);

        Notification::assertSentTo($author, ReviewModerated::class, function (ReviewModerated $notification) {
            return $notification->toArray(new User())['status'] === Review::STATUS_REJECTED;
        });
    }

    public function test_admin_can_hide_and_restore_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $author = User::factory()->create();
        $review = Review::factory()->state([
            'user_id' => $author->id,
            'moderation_status' => Review::STATUS_APPROVED,
            'is_public' => true,
        ])->create();

        $hideResponse = $this->actingAs($admin)
            ->post(route('admin.moderation.reviews.hide', $review), [
                'notes' => 'Disembunyikan sementara.',
            ]);

        $hideResponse->assertRedirect();
        $review->refresh();
        $this->assertFalse($review->is_public);
        $this->assertNotNull($review->hidden_at);

        $restoreResponse = $this->actingAs($admin)
            ->post(route('admin.moderation.reviews.restore', $review));

        $restoreResponse->assertRedirect();
        $review->refresh();
        $this->assertTrue($review->is_public);
        $this->assertNull($review->hidden_at);
    }

    public function test_non_admin_cannot_access_moderation_routes(): void
    {
        $user = User::factory()->create(['role' => 'member']);
        $gallery = Gallery::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.moderation.index'));
        $response->assertForbidden();

        $postResponse = $this->actingAs($user)
            ->post(route('admin.moderation.galleries.approve', $gallery));
        $postResponse->assertForbidden();
    }
}
