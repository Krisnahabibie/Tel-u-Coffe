<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'reservasis';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'user_id',
        'nama_pemesan',
        'no_hp',
        'tanggal_reservasi',
        'jam_reservasi',
        'jumlah_orang',
        'catatan',
        'status'
    ];

    /**
     * Relasi ke User
     * Satu reservasi punya satu pembuat (user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}