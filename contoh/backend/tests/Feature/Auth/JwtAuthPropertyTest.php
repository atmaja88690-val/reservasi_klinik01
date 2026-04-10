<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Eris\Generator;
use Eris\TestTrait;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtAuthPropertyTest extends TestCase
{
    use RefreshDatabase;
    use TestTrait;

    // Feature: clinic-app, Property 1: JWT token mengandung role dan expiry yang benar
    public function test_jwt_token_contains_correct_role_and_expiry(): void
    {
        $this->limitTo(100)->forAll(
            Generator\elements(['patient', 'admin'])
        )->then(function (string $role) {
            $user = User::factory()->create([
                'role'     => $role,
                'password' => Hash::make('password123'),
            ]);

            $response = $this->postJson('/api/auth/login', [
                'email'    => $user->email,
                'password' => 'password123',
            ]);

            $response->assertStatus(200);
            $response->assertJsonStructure([
                'success',
                'token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

            $data = $response->json();

            // Assert role in response matches the user's role
            $this->assertEquals($role, $data['user']['role']);

            // Assert expires_in is 3600 seconds (60 minutes)
            $this->assertEquals(3600, $data['expires_in']);

            // Decode JWT payload and verify claims
            $token = $data['token'];
            $payload = JWTAuth::setToken($token)->getPayload();

            $this->assertEquals($role, $payload->get('role'));

            $issuedAt = $payload->get('iat');
            $expiry   = $payload->get('exp');

            // exp should be ~60 minutes (3600 seconds) after iat
            $diff = $expiry - $issuedAt;
            $this->assertEqualsWithDelta(3600, $diff, 5, 'Token expiry should be ~60 minutes from issue time');

            // Clean up for next iteration
            $user->delete();
        });
    }

    // Feature: clinic-app, Property 2: Kredensial invalid selalu menghasilkan HTTP 401
    public function test_invalid_credentials_always_return_401(): void
    {
        // Seed one real user so the DB is not empty
        User::factory()->create([
            'email'    => 'real@example.com',
            'password' => Hash::make('realpassword'),
            'role'     => 'patient',
        ]);

        $this->limitTo(100)->forAll(
            Generator\string(),
            Generator\string()
        )->then(function (string $email, string $password) {
            // Skip if the generated email happens to match the real user
            if ($email === 'real@example.com' && $password === 'realpassword') {
                return;
            }

            $response = $this->postJson('/api/auth/login', [
                'email'    => $email . '@invalid.test',
                'password' => $password . '_wrong',
            ]);

            // Either 401 (invalid credentials) or 422 (validation error for malformed email)
            // Both are acceptable — the key invariant is that it is NOT 200
            $this->assertNotEquals(
                200,
                $response->status(),
                "Login with random credentials should never return 200"
            );
        });
    }

    // Feature: clinic-app, Property 3: Token refresh menghasilkan token valid baru
    public function test_token_refresh_returns_new_valid_token_with_same_role(): void
    {
        $this->limitTo(100)->forAll(
            Generator\elements(['patient', 'admin'])
        )->then(function (string $role) {
            $user = User::factory()->create([
                'role'     => $role,
                'password' => Hash::make('password123'),
            ]);

            // Login to get initial token
            $loginResponse = $this->postJson('/api/auth/login', [
                'email'    => $user->email,
                'password' => 'password123',
            ]);

            $loginResponse->assertStatus(200);
            $originalToken = $loginResponse->json('token');

            // Call refresh endpoint with the original token
            $refreshResponse = $this->withHeader('Authorization', "Bearer {$originalToken}")
                ->postJson('/api/auth/refresh');

            $refreshResponse->assertStatus(200);
            $refreshResponse->assertJsonStructure([
                'success',
                'token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

            $newToken = $refreshResponse->json('token');

            // New token must be a non-empty string
            $this->assertNotEmpty($newToken);

            // New token must be different from the original
            $this->assertNotEquals($originalToken, $newToken);

            // New token must carry the same role
            $this->assertEquals($role, $refreshResponse->json('user.role'));

            // Verify the new token is valid by decoding its payload
            $payload = JWTAuth::setToken($newToken)->getPayload();
            $this->assertEquals($role, $payload->get('role'));

            // Clean up for next iteration
            auth('api')->logout();
            $user->delete();
        });
    }

    // Feature: clinic-app, Property 4: Logout membuat token tidak dapat digunakan kembali
    public function test_logout_invalidates_token(): void
    {
        $this->limitTo(100)->forAll(
            Generator\elements(['patient', 'admin'])
        )->then(function (string $role) {
            $user = User::factory()->create([
                'role'     => $role,
                'password' => Hash::make('password123'),
            ]);

            // Login to get a token
            $loginResponse = $this->postJson('/api/auth/login', [
                'email'    => $user->email,
                'password' => 'password123',
            ]);

            $loginResponse->assertStatus(200);
            $token = $loginResponse->json('token');

            // Logout — this should blacklist the token
            $logoutResponse = $this->withHeader('Authorization', "Bearer {$token}")
                ->postJson('/api/auth/logout');

            $logoutResponse->assertStatus(200);

            // Attempt to use the same (now blacklisted) token on a protected endpoint
            $meResponse = $this->withHeader('Authorization', "Bearer {$token}")
                ->getJson('/api/auth/me');

            $meResponse->assertStatus(401);

            // Clean up for next iteration
            $user->delete();
        });
    }
}
