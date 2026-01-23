<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminSecret
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->query('key') !== env('ADMIN_SECRET')) {
            abort(404);
        }

        return $next($request);
    }
}
