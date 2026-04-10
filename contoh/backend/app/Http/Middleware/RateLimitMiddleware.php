<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'rate_limit:' . ($request->user()?->id ?? $request->ip());

        $executed = RateLimiter::attempt(
            $key,
            60,
            function () {},
            60
        );

        if (! $executed) {
            $retryAfter = RateLimiter::availableIn($key);

            return response()->json([
                'success' => false,
                'message' => 'Too many requests. Please try again later.',
            ], 429)->withHeaders([
                'Retry-After' => $retryAfter,
            ]);
        }

        return $next($request);
    }
}
