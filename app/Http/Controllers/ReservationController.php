<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * TAMPILKAN FORM RESERVASI (Customer)
     * Route: GET /reservasi
     */
    public function index()
    {
        return view('reservasi.index');
    }

    /**
     * SIMPAN DATA RESERVASI (Customer)
     * Route: POST /reservasi
     */
    public function store(Request $request)
    {
        // 1. VALIDASI INPUT
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'no_hp' => 'required|string|min:10|max:15',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi' => 'required',
            'jumlah_orang' => 'required|integer|min:1|max:20',
            'catatan' => 'nullable|string|max:500'
        ], [
            // Pesan error custom (bahasa Indonesia)
            'nama_pemesan.required' => 'Nama pemesan harus diisi',
            'no_hp.required' => 'Nomor HP harus diisi',
            'no_hp.min' => 'Nomor HP minimal 10 digit',
            'tanggal_reservasi.required' => 'Tanggal reservasi harus diisi',
            'tanggal_reservasi.after_or_equal' => 'Tanggal tidak boleh di masa lalu',
            'jam_reservasi.required' => 'Jam reservasi harus diisi',
            'jumlah_orang.required' => 'Jumlah orang harus diisi',
            'jumlah_orang.max' => 'Maksimal 20 orang per reservasi'
        ]);

        // 2. CEK APAKAH JAM OPERASIONAL CAFE (08:00 - 22:00)
        $jam = \Carbon\Carbon::parse($request->jam_reservasi);
        $jamBuka = \Carbon\Carbon::parse('08:00');
        $jamTutup = \Carbon\Carbon::parse('22:00');

        if ($jam->lessThan($jamBuka) || $jam->greaterThan($jamTutup)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Maaf, cafe buka jam 08:00 - 22:00 WIB.');
        }

        // 3. SIMPAN KE DATABASE
        Reservasi::create([
            'user_id' => Auth::id(),
            'nama_pemesan' => $request->nama_pemesan,
            'no_hp' => $request->no_hp,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi' => $request->jam_reservasi,
            'jumlah_orang' => $request->jumlah_orang,
            'catatan' => $request->catatan,
            'status' => 'pending'
        ]);

        // 4. REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('reservasi.index')
            ->with('success', 'Reservasi berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    /**
     * TAMPILKAN DAFTAR RESERVASI (Admin)
     * Route: GET /reservasi/admin
     */
    public function adminIndex()
    {
        // Ambil semua reservasi, urutkan terbaru
        $reservasis = Reservasi::with('user')
            ->orderBy('tanggal_reservasi', 'desc')
            ->orderBy('jam_reservasi', 'desc')
            ->paginate(10);

        return view('reservasi.admin-index', compact('reservasis'));
    }

    /**
     * UPDATE STATUS RESERVASI (Admin)
     * Route: POST /reservasi/{id}/update-status
     */
    public function updateStatus(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $reservasi->update([
            'status' => $request->status
        ]);

        return redirect()->back()
            ->with('success', 'Status reservasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->delete();

        return redirect()->route('reservasi.admin')
            ->with('success', 'Reservasi berhasil dihapus!');
    }

    /**
     * RIWAYAT RESERVASI USER (Customer)
     * Route: GET /reservasi/history
     */
    public function history()
    {
        $reservasis = Reservasi::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('reservasi.history', compact('reservasis'));
    }
}