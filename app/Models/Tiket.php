<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// TAMBAHKAN 'use' STATEMENT INI
use App\Models\Reservasi;
use App\Models\Jadwal;
use App\Models\Kursi;

class Tiket extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_tiket';
    protected $fillable = ['id_reservasi', 'id_jadwal', 'id_kursi'];

    /**
     * Relasi: Satu Tiket milik satu Reservasi.
     */
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }

    /**
     * Relasi: Satu Tiket milik satu Jadwal.
     */
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'id_jadwal', 'id_jadwal');
    }

    /**
     * Relasi: Satu Tiket milik satu Kursi.
     */
    public function kursi()
    {
        return $this->belongsTo(Kursi::class, 'id_kursi', 'id_kursi');
    }
}