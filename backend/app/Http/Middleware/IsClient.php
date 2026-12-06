<?php

namespace App\Http\Middleware;
// app/Http/Middleware/IsClient.php



use Closure;
use Illuminate\Http\Request;

class IsClient
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->role !== 'client') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        return $next($request);
    }
}
