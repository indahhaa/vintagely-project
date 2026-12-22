<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOwnerRole
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->role !== 'owner') {
            abort(403, 'Akses khusus Owner.');
        }

        return $next($request);
    }
}
