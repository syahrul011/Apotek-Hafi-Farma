<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Jika sesi administrator aktif, izinkan akses panel admin
        if (session()->has('admin_id')) {
            return $next($request);
        }

        // 2. Jika login sebagai pelanggan dan belum login admin, tolak akses dengan 403
        if (auth()->check() && auth()->user()->role === 'pelanggan') {
            abort(403, 'Akses ditolak. Akun Anda saat ini login sebagai Pelanggan dan tidak memiliki hak akses administrator.');
        }

        // 3. Jika belum login sama sekali, arahkan ke login admin
        return redirect()->route('admin.login')->with('error', 'Silakan login terlebih dahulu untuk mengakses panel administrasi.');
    }
}
