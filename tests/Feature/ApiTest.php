<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_lists_locally_persisted_resources(): void
    {
        $media = Media::factory()->create();
        $review = User::factory()->create()->reviews()->create(['media_id' => $media->id, 'rating' => 4]);

        $this->getJson('/api/media')->assertOk()->assertJsonPath('data.0.id', $media->id);
        $this->getJson('/api/product')->assertOk();
        $this->getJson('/api/review')->assertOk()->assertJsonPath('data.0.id', $review->id);
        $this->getJson('/api/media/999999')->assertNotFound();
    }

    public function test_login_returns_bearer_token_and_logout_revokes_it(): void
    {
        $user = User::factory()->create(['email' => 'api@example.test', 'password' => 'password']);
        $login = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password']);
        $login->assertCreated()->assertJsonStructure(['token', 'user']);
        $token = $login->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/me')->assertOk()->assertJsonPath('data.email', $user->email);
        $this->withHeader('Authorization', 'Bearer '.$token)->postJson('/api/logout')->assertNoContent();
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_invalid_login_token_and_validation_are_json_errors(): void
    {
        $this->postJson('/api/login', ['email' => 'missing@example.test', 'password' => 'wrong'])->assertUnauthorized();
        $this->withHeader('Authorization', 'Bearer invalid-token')->getJson('/api/me')->assertUnauthorized();
        $this->postJson('/api/login', ['email' => 'bad'])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_authenticated_user_can_create_and_update_only_own_review(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $media = Media::factory()->create();
        $token = $owner->createToken('test')->plainTextToken;

        $created = $this->authToken($token)->postJson('/api/review', ['media_id' => $media->id, 'rating' => 5, 'content' => 'API']);
        $created->assertCreated()->assertJsonPath('data.rating', 5);
        $review = Review::firstOrFail();
        $this->authToken($token)->putJson('/api/review/'.$review->id, ['rating' => 4, 'content' => 'Modifié'])->assertOk()->assertJsonPath('data.rating', 4);
        $otherToken = $other->createToken('test')->plainTextToken;
        $this->app['auth']->forgetGuards();
        $this->authToken($otherToken)->putJson('/api/review/'.$review->id, ['rating' => 1])->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->authToken($token)->postJson('/api/review', ['media_id' => $media->id, 'rating' => 4])->assertUnprocessable();
    }

    public function test_banned_users_cannot_login_or_use_existing_api_tokens(): void
    {
        $user = User::factory()->create(['email' => 'banned-api@example.test', 'password' => 'password', 'is_banned' => true]);
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertForbidden();
        $token = $user->createToken('test')->plainTextToken;
        $this->authToken($token)->getJson('/api/me')->assertForbidden();
    }

    private function authToken(string $token): self
    {
        return $this->withHeader('Authorization', 'Bearer '.$token)->withHeader('Accept', 'application/json');
    }
}
