<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Tampilkan detail film dan jadwalnya, dikelompokkan per tanggal.
     */
    public function showMovieSchedules($id_film)
    {
        $film = Film::findOrFail($id_film);
        
        // Ambil jadwal film ini dari hari ini dan ke depan
        $jadwals = Jadwal::where('id_film', $id_film)
            ->where('tanggal_penayangan', '>=', now()->format('Y-m-d'))
            ->with('studio') // Eager load relasi studio
            ->orderBy('tanggal_penayangan', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get()
            ->groupBy('tanggal_penayangan'); // Kelompokkan berdasarkan tanggal

        return view('movie-detail', [
            'film' => $film,
            'jadwalsPerTanggal' => $jadwals
        ]);
    }
}