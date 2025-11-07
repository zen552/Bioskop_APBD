<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// PASTIKAN 3 'use' STATEMENT INI ADA
use App\Models\Film;
use App\Models\Studio;
use App\Models\Tiket;

class Jadwal extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_jadwal';
    
    /**
     * TAMBAHKAN ARRAY $fillable INI
     * Ini adalah "daftar tamu" kolom yang boleh diisi
     */
    protected $fillable = [
        'id_film',
        'id_studio',
        'tanggal_penayangan',
        'jam_mulai',
        'jam_selesai',
        'harga',
    ];

    public function film()
    {
        return $this->belongsTo(Film::class, 'id_film', 'id_film');
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class, 'id_studio', 'id_studio');
    }

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_jadwal', 'id_jadwal');
    }
}