<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login DAN rolenya 'admin'
        if (Auth::check() && Auth::user()->role == 'admin') {
            // Jika ya, izinkan masuk
            return $next($request);
        }

        // Jika bukan, tendang balik ke halaman utama
        return redirect('/');
    }
}