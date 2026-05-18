<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VicePresidentMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->isVicePresident()) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
