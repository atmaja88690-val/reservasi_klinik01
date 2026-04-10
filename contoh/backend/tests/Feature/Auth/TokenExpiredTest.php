<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * Validates: Requirements 1.4
 *
 * Tests token expired behavior: expired tokens, missing tokens, and invalid tokens
 * should all return HTTP 401 with appropriate messages.
 */
class TokenExpiredTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function expired_token_returns_401_with_token_has_expired_message(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
            'role'     => 'patient',
        ]);

        // Build an expired JWT string directly using the app secret, bypassing library validation.
        $secret = config('jwt.secret');
        $header  = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $claims  = base64_encode(json_encode([
            'iss'  => config('app.url'),
            'iat'  => now()->subMinutes(70)->timestamp,
            'exp'  => now()->subMinutes(10)->timestamp,
            'nbf'  => now()->subMinutes(70)->timestamp,
            'jti'  => \Illuminate\Support\Str::random(16),
            'sub'  => (string) $user->getJWTIdentifier(),
            'role' => $user->role,
        ]));
        // Use URL-safe base64 (no padding)
        $header = rtrim(strtr($header, '+/', '-_'), '=');
        $claims = rtrim(strtr($claims, '+/', '-_'), '=');
        $sig    = rtrim(strtr(base64_encode(hash_hmac('sha256', "{$header}.{$claims}", $secret, true)), '+/', '-_'), '=');
        $expiredToken = "{$header}.{$claims}.{$sig}";

        $response = $this->withHeader('Authorization', "Bearer {$expiredToken}")
            ->getJson('/api/auth/me');

        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
            'message' => 'Token has expired',
        ]);
    }

    /** @test */
    public function missing_token_returns_401_with_token_not_provided_message(): void
    {
        $response = $this->getJson('/api/auth/me');

        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
            'message' => 'Token not provided',
        ]);
    }

    /** @test */
    public function invalid_token_returns_401_with_token_is_invalid_message(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer this.is.not.a.valid.jwt.token')
            ->getJson('/api/auth/me');

        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
            'message' => 'Token is invalid',
        ]);
    }
}
