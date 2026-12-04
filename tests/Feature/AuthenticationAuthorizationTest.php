<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_registration_authenticates_user_and_assigns_the_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nouvel utilisateur',
            'email' => 'new@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'new@example.test')->firstOrFail();

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->hasRole('user'));
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_password_reset_generates_a_french_notification_with_a_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'reset@example.test', 'name' => 'Utilisateur Test']);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user): bool {
            $mail = $notification->toMail($user);
            $html = $mail->render();

            $this->assertSame('Réinitialisation de votre mot de passe CultPeak', $mail->subject);
            $this->assertStringContainsString('Bonjour Utilisateur Test', $html);
            $this->assertStringContainsString(route('password.reset', ['token' => $notification->token, 'email' => $user->email]), $html);

            return true;
        });
    }

    public function test_invalid_and_valid_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'login@example.test', 'password' => 'password123']);
        $user->assignRole('user');

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'duplicate@example.test']);

        $this->post('/register', [
            'name' => 'Doublon',
            'email' => 'duplicate@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');
    }

    public function test_banned_user_cannot_login_and_existing_session_is_blocked(): void
    {
        $user = User::factory()->create(['email' => 'banned@example.test', 'password' => 'password123', 'is_banned' => true]);
        $user->assignRole('user');

        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get('/account')->assertForbidden();
        $this->assertGuest();
    }

    public function test_guest_and_user_are_denied_from_admin_but_admin_is_allowed(): void
    {
        $this->get('/account')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));

        $user = User::factory()->create();
        $user->assignRole('user');
        $this->actingAs($user)->get('/admin')->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_submitted_role_and_permission_fields_cannot_escalate_privileges(): void
    {
        $this->post('/register', [
            'name' => 'Tentative élévation',
            'email' => 'escalation@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'permission' => 'admin.access',
        ]);

        $user = User::where('email', 'escalation@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole('user'));
        $this->assertFalse($user->hasRole('admin'));
        $this->assertFalse($user->can('admin.access'));
    }

    public function test_profile_updates_are_owned_by_the_authenticated_user(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->assertTrue(Gate::forUser($owner)->allows('update', $owner));
        $this->assertFalse(Gate::forUser($owner)->allows('update', $other));

        $this->actingAs($owner)->put('/account/profile', [
            'name' => 'Nom modifié',
            'email' => $owner->email,
            'role' => 'admin',
        ])->assertRedirect(route('account.edit'));

        $this->assertSame('Nom modifié', $owner->fresh()->name);
        $this->assertFalse($owner->fresh()->hasRole('admin'));
    }

    public function test_authenticated_user_can_update_password_with_current_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password']);
        $this->actingAs($user);

        $this->put('/account/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('account.edit'));

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }
}
