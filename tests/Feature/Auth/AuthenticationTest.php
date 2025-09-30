<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    /** ---------- Дополнения: reset password ---------- */

    public function test_password_reset_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'me@example.test']);

        $response = $this->post('/forgot-password', [
            'email' => 'me@example.test',
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create(['email' => 'me@example.test']);

        $this->post('/forgot-password', ['email' => 'me@example.test']);

        $token = null;
        Notification::assertSentTo(
            $user,
            ResetPassword::class,
            function (ResetPassword $notification) use (&$token) {
                $token = $notification->token;
                return true;
            }
        );

        $this->post('/reset-password', [
            'token'                 => $token,
            'email'                 => 'me@example.test',
            'password'              => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('new-secret-123', $user->fresh()->password));
    }

    /** ---------- Дополнения: API токены Sanctum ---------- */

    public function test_api_token_is_issued_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email'    => 'me@example.test',
            'password' => Hash::make('secret123'),
        ]);

        $res = $this->postJson('/api/auth/token', [
            'email'       => 'me@example.test',
            'password'    => 'secret123',
            'device_name' => 'phpunit',
        ], ['Accept' => 'application/json']);

        $res->assertCreated()->assertJsonStructure(['token']);
    }

    public function test_api_token_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email'    => 'me@example.test',
            'password' => Hash::make('secret123'),
        ]);

        $res = $this->postJson('/api/auth/token', [
            'email'       => 'me@example.test',
            'password'    => 'wrong',
            'device_name' => 'phpunit',
        ], ['Accept' => 'application/json']);

        $res->assertStatus(422);
    }

    public function test_api_token_can_be_revoked(): void
    {
        $user  = User::factory()->create(['password' => Hash::make('secret123')]);
        $token = $user->createToken('phpunit')->plainTextToken;

        $res = $this->deleteJson('/api/auth/token', [], [
            'Authorization' => "Bearer {$token}",
            'Accept'        => 'application/json',
        ]);

        $res->assertNoContent();
    }

    public function test_api_tasks_is_unauthenticated_without_token(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }
}
