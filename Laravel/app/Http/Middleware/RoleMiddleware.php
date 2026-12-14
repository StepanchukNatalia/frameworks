<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        $permissions = [
            'client' => ['GET', 'HEAD'],
            'manager' => ['GET', 'HEAD', 'POST', 'PUT', 'PATCH'],
            'admin' => ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE'],
        ];

        $allowedMethods = $permissions[$user->role] ?? [];

        if (!in_array($request->method(), $allowedMethods, true)) {
            return response()->json([
                'message' => 'Access denied'
            ], 403);
        }

        return $next($request);
    }
}