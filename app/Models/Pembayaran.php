<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// TAMBAHKAN 'use' STATEMENT INI
use App\Models\Reservasi;

class Pembayaran extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['id_reservasi', 'metode_pembayaran'];

    /**
     * Relasi: Satu Pembayaran milik satu Reservasi.
     */
    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class, 'id_reservasi', 'id_reservasi');
    }
}