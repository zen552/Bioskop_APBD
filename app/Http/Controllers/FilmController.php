<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Tampilkan homepage dengan daftar film "Now Playing".
     */
    public function index()
    {
        $films = Film::whereHas('jadwal', function($query) {
            $query->where('tanggal_penayangan', '>=', now()->format('Y-m-d'));
        })
        ->orderBy('tahun_terbit', 'desc') // <-- TAMBAHKAN INI (desc = terbaru dulu)
        ->get();

        return view('home', ['films' => $films]);
    }
}