<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * TAMPILKAN DAFTAR PRODUK (Halaman Admin)
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter berdasarkan kategori jika ada
        if ($request->has('kategori') && $request->kategori != null) {
            $query->where('kategori_produk', $request->kategori);
        }

        $products = $query->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * TAMPILKAN FORM TAMBAH PRODUK
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * SIMPAN PRODUK BARU
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string',
            'harga_produk' => 'required|numeric|min:0',
            'stok_produk' => 'required|integer|min:0',
            'kategori_produk' => 'required|in:coffee,non-coffee,food',
            'foto_produk' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload foto
        $fotoPath = null;
        if ($request->hasFile('foto_produk')) {
            $fotoPath = $request->file('foto_produk')->store('products', 'public');
        }

        // Simpan ke database
        Product::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'harga_produk' => $request->harga_produk,
            'stok_produk' => $request->stok_produk,
            'kategori_produk' => $request->kategori_produk,
            'foto_produk' => $fotoPath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * TAMPILKAN FORM EDIT PRODUK
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * UPDATE PRODUK
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi_produk' => 'nullable|string',
            'harga_produk' => 'required|numeric|min:0',
            'stok_produk' => 'required|integer|min:0',
            'kategori_produk' => 'required|in:coffee,non-coffee,food',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Jika ada foto baru, upload dan hapus foto lama
        if ($request->hasFile('foto_produk')) {
            // Hapus foto lama
            if ($product->foto_produk) {
                Storage::disk('public')->delete($product->foto_produk);
            }
            // Upload foto baru
            $product->foto_produk = $request->file('foto_produk')->store('products', 'public');
        }

        // Update data lainnya
        $product->update([
            'nama_produk' => $request->nama_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'harga_produk' => $request->harga_produk,
            'stok_produk' => $request->stok_produk,
            'kategori_produk' => $request->kategori_produk,
            'foto_produk' => $product->foto_produk,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * HAPUS PRODUK
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus foto jika ada
        if ($product->foto_produk) {
            Storage::disk('public')->delete($product->foto_produk);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}