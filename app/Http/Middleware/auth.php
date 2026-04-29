<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class auth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $except = ['/login', '/register', '/forgot-password', '/reset-password'];
        if (in_array($request->path(), $except)) {
            return $next($request);
        }
        if (!session()->has('user')) {
            return redirect('/login');
        }
        return $next($request);
    }
}
