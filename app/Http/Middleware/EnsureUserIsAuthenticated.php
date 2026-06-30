<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAuthenticated
{
    /**
     * Handle an incoming request.
     * Middleware ini memastikan user harus login untuk akses halaman admin
     * Jika belum login, redirect ke halaman login
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah authenticated
        if (!Auth::check()) {
            return redirect()->route('login')
                           ->with('error', 'Silakan login terlebih dahulu');
        }

        return $next($request);
    }
}
