<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommunityModerationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Permission::findOrCreate('admin.access', 'web');
        $role = Role::findOrCreate('admin', 'web');
        $role->givePermissionTo('admin.access');
        $admin = User::factory()->create();
        $admin->assignRole($role);

        return $admin;
    }

    public function test_user_can_publish_edit_like_and_report_an_evaluation(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/101*' => Http::response([
            'id' => 101, 'title' => 'Film', 'overview' => 'Résumé', 'release_date' => '2024-01-01',
        ], 200)]);
        $author = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($author)->post('/media/movie/101/reviews', ['rating' => 5, 'content' => 'Excellent'])->assertRedirect();
        $review = Review::firstOrFail();
        $this->actingAs($author)->patch('/reviews/'.$review->id, ['rating' => 4, 'content' => 'Très bon'])->assertRedirect();
        $this->actingAs($other)->post('/reviews/'.$review->id.'/likes')->assertRedirect();
        $this->actingAs($other)->post('/reviews/'.$review->id.'/reports', ['reason' => 'À vérifier'])->assertRedirect();

        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'rating' => 4]);
        $this->assertDatabaseHas('review_likes', ['review_id' => $review->id, 'user_id' => $other->id]);
        $this->assertDatabaseHas('review_reports', ['review_id' => $review->id, 'user_id' => $other->id, 'status' => 'pending']);
        $this->actingAs($other)->post('/reviews/'.$review->id.'/reports', ['reason' => 'Encore'])->assertSessionHasErrors('reason');
        $this->actingAs($author)->post('/reviews/'.$review->id.'/likes')->assertForbidden();
    }

    public function test_guest_and_duplicate_evaluation_are_rejected(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/101*' => Http::response([
            'id' => 101, 'title' => 'Film', 'overview' => 'Résumé', 'release_date' => '2024-01-01',
        ], 200)]);
        $media = Media::factory()->create(['external_id' => '101', 'api_source' => 'tmdb', 'type' => 'movie']);
        $user = User::factory()->create();
        $user->reviews()->create(['media_id' => $media->id, 'rating' => 3]);

        $this->post('/media/movie/'.$media->external_id.'/reviews', ['rating' => 5])->assertRedirect('/login');
        $this->actingAs($user)->post('/media/movie/'.$media->external_id.'/reviews', ['rating' => 5])->assertSessionHasErrors('rating');
    }

    public function test_admin_can_moderate_and_resolve_pending_reports(): void
    {
        $admin = $this->admin();
        $author = User::factory()->create();
        $reporter = User::factory()->create();
        $media = Media::factory()->create();
        $review = $author->reviews()->create(['media_id' => $media->id, 'rating' => 2, 'content' => 'À modérer']);
        $report = $reporter->reviewReports()->create(['review_id' => $review->id, 'reason' => 'Inapproprié', 'status' => 'pending']);

        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertSee('Inapproprié');
        $this->actingAs($admin)->delete('/admin/reviews/'.$review->id)->assertRedirect();
        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
        $this->assertDatabaseHas('review_reports', ['id' => $report->id, 'status' => 'resolved']);
        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertSee('supprimé');
    }

    public function test_normal_user_cannot_access_admin_and_admin_can_ban_user(): void
    {
        $user = User::factory()->create();
        $admin = $this->admin();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->patch('/admin/users/'.$user->id.'/ban')->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_banned' => 1]);
    }
}
