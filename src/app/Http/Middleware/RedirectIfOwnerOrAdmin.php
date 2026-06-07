<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfOwnerOrAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            if (auth()->user()->hasRole('super_admin')) {
                return redirect('/admin');
            }
            if (auth()->user()->hasRole('pemilik_rental')) {
                return redirect('/owner');
            }
        }

        return $next($request);
    }
}
