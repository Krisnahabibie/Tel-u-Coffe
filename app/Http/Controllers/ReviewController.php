<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user', 'product')->latest()->get();
        return view('reviews.index_admin', compact('reviews'));
    }

    // Menampilkan Form Review
    public function create($product_id)
    {
        $product = Product::findOrFail($product_id);

        $existingReview = Review::where('user_id', Auth::id())
                                ->where('product_id', $product_id)
                                ->first();

        if ($existingReview) {
            return redirect()->route('orders.index')->with('error', 'Anda sudah mengulas produk ini sebelumnya.');
        }

        // Kita kirim data product saja, order tidak perlu
        return view('reviews.create', compact('product'));
    }

    // Menyimpan Review
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5',
            'product_id' => 'required|exists:products,id',
        ]);

        // Cek lagi untuk keamanan ganda sebelum simpan
        $existingReview = Review::where('user_id', Auth::id())
                                ->where('product_id', $request->product_id)
                                ->exists();

        if ($existingReview) {
            return redirect()->route('orders.index')->with('error', 'Anda sudah mengulas produk ini.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('orders.index')->with('success', 'Terima kasih atas ulasan Anda!');
        }
    
            // ===================================
            // [BARU]: READ (Untuk Edit Form) & Security Check
            // ===================================
            public function edit($product_id)
            {
                $review = Review::where('product_id', $product_id)
                                ->where('user_id', Auth::id())
                                ->firstOrFail();

                return view('reviews.edit', compact('review'));
            }
            
            // ===================================
            // [BARU]: UPDATE
            // ===================================
            public function update(Request $request, $product_id)
            {
                $review = Review::where('product_id', $product_id)
                                ->where('user_id', Auth::id())
                                ->firstOrFail();

                $request->validate([
                    'rating' => 'required|integer|min:1|max:5',
                    'komentar' => 'required|string|min:5',
                ]);

                $review->update([
                    'rating' => $request->rating,
                    'komentar' => $request->komentar
                ]);

                return redirect()->route('orders.index')->with('success', 'Ulasan berhasil diperbarui!');
            }
            
            // ===================================
            // [BARU]: DELETE
            // ===================================
            public function destroy($product_id)
            {
                $review = Review::where('user_id', Auth::id())
                                ->where('product_id', $product_id)
                                ->firstOrFail();

                
                $review->delete();

                return redirect()->route('orders.index')->with('success', 'Ulasan berhasil dihapus.');
            }
        }
    