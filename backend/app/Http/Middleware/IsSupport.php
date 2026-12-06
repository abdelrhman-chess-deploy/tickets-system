<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// app/Http/Middleware/IsSupport.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsSupport
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->role !== 'support') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
