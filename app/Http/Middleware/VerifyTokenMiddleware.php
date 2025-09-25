<?php

namespace App\Http\Middleware;

use App\Models\Token;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');

        if (!$token) {
            return response()->json([
                'message' => 'Token is required'
            ], 401);
        }

        $tokenExists = Token::query()->where('token', $token)->exists();

        if (!$tokenExists) {
            return response()->json([
                'message' => 'Invalid token'
            ], 401);
        }

        return $next($request);
    }
}
