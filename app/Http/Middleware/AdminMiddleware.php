<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Allow access to login page without authentication
        if ($request->routeIs('admin.login')) {
            return $next($request);
        }

        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Check if user is admin
        if (!Auth::user()->is_admin) {
            abort(403, 'Unauthorized access. Admin only.');
        }

        return $next($request);
    }
}