<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckBanned
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->is_banned) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda telah diblokir. Hubungi administrator.');
        }

        if (Auth::check() && Auth::user()->suspended_until && Auth::user()->suspended_until->isFuture()) {
            $until = Auth::user()->suspended_until->format('d M Y H:i');
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', "Akun Anda dibekukan sementara sampai {$until}.");
        }

        return $next($request);
    }
}
