<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_get_token_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/auth/token', [
            'email' => 'test@example.com',
            'password' => 'secret123',
            'device_name' => 'TestDevice',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['token']);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    /** @test */
    public function user_cannot_get_token_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'wrong@example.com',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this->postJson('/api/auth/token', [
            'email' => 'wrong@example.com',
            'password' => 'incorrect',
            'device_name' => 'TestDevice',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Invalid credentials']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /** @test */
    public function user_cannot_get_token_with_nonexistent_email(): void
    {
        $response = $this->postJson('/api/auth/token', [
            'email' => 'notfound@example.com',
            'password' => 'irrelevant',
            'device_name' => 'TestDevice',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Invalid credentials']);
    }

    /** @test */
    public function user_can_revoke_token(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $token = $user->createToken('TestDevice')->plainTextToken;

        $response = $this->withToken($token)->deleteJson('/api/auth/token');

        $response->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
