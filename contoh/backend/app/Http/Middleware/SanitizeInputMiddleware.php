<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInputMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $sanitized = $this->sanitize($request->all());
        $request->merge($sanitized);

        return $next($request);
    }

    /**
     * Recursively sanitize input values.
     */
    protected function sanitize(mixed $input): mixed
    {
        if (is_array($input)) {
            return array_map(fn ($value) => $this->sanitize($value), $input);
        }

        if (is_string($input)) {
            // Strip HTML tags to prevent XSS, then encode remaining special chars
            return htmlspecialchars(strip_tags($input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        // Leave non-string, non-array values (int, bool, null, uploaded files) untouched
        return $input;
    }
}
