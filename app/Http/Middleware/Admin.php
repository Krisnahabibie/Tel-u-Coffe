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
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Ambil peran user dan ubah ke huruf kecil untuk perbandingan yang konsisten
        $userRole = strtolower(Auth::user()->role); // PENTING: Mengatasi masalah case
        
        // IZINKAN jika role adalah 'admin' ATAU 'manager'
        if ($userRole === 'admin' || $userRole === 'manager') {
            return $next($request);
        }

        // Jika bukan Admin/Manager, alihkan ke home (tampilan customer)
        return redirect('/home')->with('error', 'Akses ditolak. Anda tidak punya izin Admin/Manager.');
    }
}