<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user sudah login dan masih pakai password default
        if (Auth::check() && Auth::user()->is_default_password) {
            // Cegah error "Redirect Loop" jika dia sudah berada di halaman ganti password
            if (!$request->routeIs('ganti-password')) {
                return redirect()->route('ganti-password');
            }
        }

        return $next($request);
    }
}