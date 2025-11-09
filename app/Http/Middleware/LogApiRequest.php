<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get user ID (if authenticated)
        $userId = auth()->id() ?? 'guest';

        // Get endpoint
        $endpoint = $request->fullUrl();

        // Get HTTP method
        $method = $request->method();

        // Get timestamp
        $timestamp = now()->toDateTimeString();

        // Log the request
        Log::info('API Request', [
            'user_id' => $userId,
            'method' => $method,
            'endpoint' => $endpoint,
            'timestamp' => $timestamp,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Continue with the request
        $response = $next($request);

        // Optionally log response status
        Log::info('API Response', [
            'user_id' => $userId,
            'endpoint' => $endpoint,
            'status_code' => $response->getStatusCode(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        return $response;
    }
}

