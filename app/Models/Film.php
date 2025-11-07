<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_film';

    /**
     * Tambahkan 'poster_path' di sini
     */
    protected $fillable = ['judul', 'genre', 'tahun_terbit', 'durasi', 'poster_path'];

    /**
     * Relasi: Satu Film bisa punya banyak Jadwal.
     */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_film', 'id_film');
    }

    /**
     * TAMBAHKAN FUNGSI HELPER INI
     * Ini akan otomatis membuat URL poster yang benar
     */
    public function getPosterUrlAttribute()
    {
        // Jika ada poster_path di database, buatkan URL-nya
        if ($this->poster_path) {
            return asset('storage/' . $this->poster_path);
        }

        // Jika tidak ada, kembalikan placeholder seperti sekarang
        return 'https://via.placeholder.com/300x450.png/222/fff?text=' . urlencode($this->judul);
    }
}