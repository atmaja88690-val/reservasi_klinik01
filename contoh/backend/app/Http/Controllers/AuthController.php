<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     * Validate credentials, return JWT with role and expiry info.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        return $this->tokenResponse($token);
    }

    /**
     * POST /api/auth/register
     * Register a new patient, return JWT token.
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'patient',
        ]);

        $token = auth('api')->login($user);

        return $this->tokenResponse($token, 201);
    }

    /**
     * POST /api/auth/logout
     * Blacklist (invalidate) the current token.
     */
    public function logout(Request $request): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out',
        ]);
    }

    /**
     * POST /api/auth/refresh
     * Return a new token from a valid existing token.
     */
    public function refresh(Request $request): JsonResponse
    {
        try {
            $token = auth('api')->refresh();
        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token is invalid or has expired',
            ], 401);
        }

        return $this->tokenResponse($token);
    }

    /**
     * GET /api/auth/me
     * Return authenticated user info.
     */
    public function me(Request $request): JsonResponse
    {
        $user = auth('api')->user();

        return response()->json([
            'success' => true,
            'user'    => $this->userPayload($user),
        ]);
    }

    /**
     * Build the standard token response payload.
     */
    private function tokenResponse(string $token, int $status = 200): JsonResponse
    {
        $user = auth('api')->user();

        return response()->json([
            'success'    => true,
            'token'      => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user'       => $this->userPayload($user),
        ], $status);
    }

    /**
     * Return a minimal user array for token responses.
     */
    private function userPayload($user): array
    {
        return [
            'id'    => $user->id,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role,
        ];
    }
}
