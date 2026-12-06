<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsClientOrSupport
{
        public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required.'
            ], 401);
        }

        if ($user->role !== 'client' && $user->role !== 'support') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Only clients and support can access this resource.'
            ], 403);
        }

        return $next($request);
    }
}
