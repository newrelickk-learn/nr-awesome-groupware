<?php

namespace App\Http\Middleware;

use App\Exceptions\AdminRequiredException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            throw new AdminRequiredException();
        }
        return $next($request);
    }
}
