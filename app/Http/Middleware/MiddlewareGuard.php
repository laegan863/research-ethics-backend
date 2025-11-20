<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MiddlewareGuard
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json(['error' => 'Token not provided'], 401);
        }

        // return response()->json([
        //     'token' => $token,
        //     'validToken' => env('BEARER_TOKEN')
        // ]);

        $validToken = env('BEARER_TOKEN');

        if ($token !== $validToken) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        return $next($request);
    }
}
