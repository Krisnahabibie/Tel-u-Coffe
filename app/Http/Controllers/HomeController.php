<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Promo;

class HomeController extends Controller
{
    /**
     * HALAMAN LANDING (Customer belum login)
     * Route: /
     */
    public function landingPage()
    {
        // Ambil semua produk
        $products = Product::all();
        
        // Ambil promo yang masih aktif
        $promos = Promo::whereDate('tanggal_berakhir', '>=', now())->get();
        
        // Kirim ke view welcome.blade.php
        return view('welcome', compact('products', 'promos'));
    }
    
    /**
     * HALAMAN DASHBOARD USER (Customer sudah login)
     * Route: /home atau /dashboard-user
     */
    public function index(Request $request)
    {
        $userRole = strtolower(auth()->user()->role);
        // Pengecekan Peran Admin/Manager
        if ($userRole === 'admin' || $userRole === 'manager') {
            return redirect('/dashboard'); // Alihkan Admin & Manager ke /dashboard
        }

        $category = $request->get('category');

        // 1. Inisialisasi Query Builder, bukan langsung mengambil semua data.
        $productsQuery = Product::query();

        // 2. Terapkan filter jika kategori ditentukan dan bukan 'Semua'
        if ($category && $category !== 'Semua') {
            // Kita menggunakan 'where' untuk memfilter berdasarkan kategori
            // Kolom di database yang digunakan diasumsikan 'kategori_produk' (berdasarkan home.blade.php)
            $productsQuery->whereRaw('LOWER(kategori_produk) = ?', [strtolower($category)]);
        }
        // 3. Ambil data yang sudah difilter (PANGGIL get() HANYA SEKALI DI AKHIR)
        // Baris ini sekarang menjadi $products = $productsQuery->get();
        $products = $productsQuery->get(); 

        // 4. Kirim data produk dan kategori yang sedang aktif ke view
        return view('home', [
            'products' => $products,
            'activeCategory' => $category ?? 'Semua' // Set default 'Semua' jika tidak ada filter
        ]);
    }
}