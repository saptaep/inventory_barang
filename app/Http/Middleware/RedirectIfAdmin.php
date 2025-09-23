<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and is admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            // If trying to access regular dashboard, redirect to admin dashboard
            if ($request->is('dashboard') && !$request->is('admin/*')) {
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}
