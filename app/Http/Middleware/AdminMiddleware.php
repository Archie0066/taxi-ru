<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('passenger')->check() || Auth::guard('passenger')->user()->email !== 'admin@taxipark.ru') {
            abort(403, 'Доступ запрещён');
        }
        return $next($request);
    }
}
