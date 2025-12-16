<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Ambil peran user dan ubah ke huruf kecil untuk perbandingan yang konsisten
        // Menggunakan operator null coalescing (?? '') untuk keamanan
        $role = strtolower(Auth::user()->role ?? ''); 
        
        // IZINKAN jika role adalah 'admin' ATAU 'manager'
         if (Auth::check() && ($role === 'admin' || $role === 'manager')) {
            return $next($request);
        }

        // Jika bukan Admin/Manager, alihkan ke home (tampilan customer)
        return redirect('/home')->with('error', 'Akses ditolak. Anda tidak punya izin Admin/Manager.');
    }
}