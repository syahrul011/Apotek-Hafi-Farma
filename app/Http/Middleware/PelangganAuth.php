<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PelangganAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // Simpan URL tujuan agar setelah login dialihkan kembali ke sini
            return redirect()->guest(route('login'))->with('error', 'Silakan masuk atau daftar terlebih dahulu.');
        }

        $user = Auth::user();

        // Cek status akun
        if (!$user->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan. Silakan hubungi apotek.');
        }

        return $next($request);
    }
}
