<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Jika belum login, tendang ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user yang sedang login ada dalam daftar role yang diizinkan
        if (in_array(Auth::user()->role, $roles)) {
            return $next($request);
        }

        // 3. Jika mencoba mengakses halaman yang bukan haknya, kembalikan ke dashboard masing-masing
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Anda tidak berhak mengakses halaman tersebut.');
        }

        return redirect()->route('user.dashboard')->with('error', 'Anda tidak berhak mengakses halaman tersebut.');
    }
}