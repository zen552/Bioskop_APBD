<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal; // <-- Panggil model Jadwal
use App\Models\Film;   // <-- Panggil model Film
use App\Models\Studio; // <-- Panggil model Studio

class JadwalController extends Controller
{
    /**
     * Tampilkan daftar semua jadwal
     */
    public function index()
    {
        // Ambil semua jadwal, urutkan dari yang paling baru
        $jadwals = Jadwal::with('film', 'studio')
                    ->orderBy('tanggal_penayangan', 'desc')
                    ->orderBy('jam_mulai', 'desc')
                    ->get();

        return view('admin.jadwals.index', ['jadwals' => $jadwals]);
    }

    /**
     * Tampilkan form untuk menambah jadwal baru
     */
    public function create()
    {
        // Kita butuh daftar film & studio untuk ditampilkan di dropdown
        $films = Film::orderBy('judul')->get();
        $studios = Studio::orderBy('nama_studio')->get();

        return view('admin.jadwals.create', [
            'films' => $films,
            'studios' => $studios
        ]);
    }

    /**
     * Simpan jadwal baru ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'id_film' => 'required|exists:films,id_film',
            'id_studio' => 'required|exists:studios,id_studio',
            'tanggal_penayangan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i', // Format '19:00'
            'harga' => 'required|numeric|min:0',
        ]);

        // 2. Ambil durasi film untuk hitung jam selesai
        $film = Film::findOrFail($request->id_film);
        
        // --- TAMBAHKAN PENGECEKAN INI ---
        if (is_null($film->durasi) || $film->durasi == '00:00:00') {
            // Jika durasi filmnya kosong, lempar error kembali
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_film' => 'Film "'.$film->judul.'" tidak memiliki durasi. Harap update data film terlebih dahulu.']);
        }
        // --- AKHIR PENGECEKAN ---
        
        $durasi = $film->durasi; // cth: "02:15:00"

        // 3. Hitung jam selesai
        $jam_mulai = \Carbon\Carbon::parse($request->jam_mulai);
        $jam_selesai = $jam_mulai->clone()
                        ->addHours((int) substr($durasi, 0, 2))   // <-- Tambah (int)
                        ->addMinutes((int) substr($durasi, 3, 2)) // <-- Tambah (int)
                        ->addSeconds((int) substr($durasi, 6, 2)); // <-- Tambah (int)

        // 4. Simpan ke database
        Jadwal::create([
            'id_film' => $request->id_film,
            'id_studio' => $request->id_studio,
            'tanggal_penayangan' => $request->tanggal_penayangan,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $jam_selesai->format('H:i:s'),
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    /**
     * Tampilkan form untuk mengedit jadwal.
     */
    public function edit(Jadwal $jadwal)
    {
        // Kita butuh daftar film & studio untuk dropdown
        $films = Film::orderBy('judul')->get();
        $studios = Studio::orderBy('nama_studio')->get();

        return view('admin.jadwals.edit', [
            'jadwal' => $jadwal, // Kirim data jadwal yang mau diedit
            'films' => $films,
            'studios' => $studios
        ]);
    }

    /**
     * Update jadwal di database.
     */
    public function update(Request $request, Jadwal $jadwal)
    {
        // 1. Validasi (sama seperti store)
        $request->validate([
            'id_film' => 'required|exists:films,id_film',
            'id_studio' => 'required|exists:studios,id_studio',
            'tanggal_penayangan' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'harga' => 'required|numeric|min:0',
        ]);

        // 2. Ambil durasi film untuk hitung jam selesai
        $film = Film::findOrFail($request->id_film);
        $durasi = $film->durasi;

        // 3. Hitung jam selesai (sama seperti store)
        $jam_mulai = \Carbon\Carbon::parse($request->jam_mulai);
        $jam_selesai = $jam_mulai->clone()
                        ->addHours((int) substr($durasi, 0, 2))
                        ->addMinutes((int) substr($durasi, 3, 2))
                        ->addSeconds((int) substr($durasi, 6, 2));

        // 4. Update data di database
        $jadwal->update([
            'id_film' => $request->id_film,
            'id_studio' => $request->id_studio,
            'tanggal_penayangan' => $request->tanggal_penayangan,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $jam_selesai->format('H:i:s'),
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.jadwals.index')->with('success', 'Jadwal berhasil diperbarui!');
    }
}