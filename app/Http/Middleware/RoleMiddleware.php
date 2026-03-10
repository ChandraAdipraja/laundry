<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Periksa apakah pengguna sudah login
        if (Auth::check()) {
            // Periksa apakah peran pengguna cocok dengan yang diperlukan
            if (in_array(Auth::user()->role, $roles)) {
                // Jika peran cocok, lanjutkan ke halaman yang diminta
                return $next($request);
            }
        }

        // Jika peran tidak cocok, arahkan ke halaman login
        return redirect()->route('login');
    }

}
