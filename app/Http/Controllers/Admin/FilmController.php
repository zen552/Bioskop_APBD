<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Film; // <-- Panggil model Film
use Illuminate\Support\Facades\Storage; // <-- Untuk mengelola file
// ... (use statement yang lain)
use App\Models\Jadwal;
use Carbon\Carbon;

class FilmController extends Controller
{
    /**
     * Tampilkan daftar semua film (untuk admin)
     */
    public function index()
    {
        $films = Film::orderBy('created_at', 'desc')->get();
        // Nanti kita akan buat view 'admin.films.index'
        return view('admin.films.index', ['films' => $films]);
    }

    /**
     * Tampilkan form untuk menambah film baru
     */
    public function create()
    {
        // Ini view yang akan kita buat di langkah berikutnya
        return view('admin.films.create');
    }

    /**
     * Simpan film baru ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'genre' => 'required|string',
            'tahun_terbit' => 'required|numeric|min:1900|max:2099', // <-- TAMBAHKAN VALIDASI
            'durasi' => 'required|date_format:H:i:s', // Format '02:15:00'
            'poster' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Wajib gambar, maks 2MB
        ]);

        // 2. Simpan poster ke storage
        // Ini akan menyimpan file di 'storage/app/public/posters'
        // dan $path akan berisi 'posters/namafile.jpg'
        $path = $request->file('poster')->store('posters', 'public');

        // 3. Buat film di database
        Film::create([
            'judul' => $request->judul,
            'genre' => $request->genre,
            'tahun_terbit' => $request->tahun_terbit, // <-- TAMBAHKAN DATA
            'durasi' => $request->durasi,
            'poster_path' => $path, // <-- Simpan path posternya
        ]);

        // 4. Arahkan kembali ke halaman index admin
        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan!');
    }
    /**
     * Tampilkan form untuk mengedit film.
     */
    public function edit(Film $film)
    {
        // $film otomatis terisi datanya berkat Route Model Binding
        return view('admin.films.edit', ['film' => $film]);
    }

    /**
     * Update film di database.
     */
    public function update(Request $request, Film $film)
    {
        // 1. Validasi (poster sekarang boleh kosong)
        $request->validate([
            'judul' => 'required|string|max:255',
            'genre' => 'required|string',
            'tahun_terbit' => 'required|numeric|min:1900|max:2099', // <-- TAMBAHKAN VALIDASI
            'durasi' => 'required|date_format:H:i:s',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Ganti jadi 'nullable'
        ]);

        // 2. Siapkan data
        $data = $request->only('judul', 'genre', 'tahun_terbit', 'durasi');

        // 3. Cek jika ada poster baru
        if ($request->hasFile('poster')) {
            // Hapus poster lama (jika ada)
            if ($film->poster_path) {
                Storage::disk('public')->delete($film->poster_path);
            }
            
            // Simpan poster baru
            $path = $request->file('poster')->store('posters', 'public');
            $data['poster_path'] = $path;
        }

        // 4. Update data film
        $film->update($data);

        // 5. Cek apakah durasi film-nya berubah
        //    'wasChanged' adalah fungsi Laravel untuk cek data SEBELUM di-update
        if ($film->wasChanged('durasi')) {
            
            // Ambil durasi baru
            $durasiBaru = $film->durasi; 

            // Ambil SEMUA JADWAL MASA DEPAN yang pakai film ini
            $jadwalsToUpdate = Jadwal::where('id_film', $film->id_film)
                                    ->where('tanggal_penayangan', '>=', now()->format('Y-m-d'))
                                    ->get();

            // Loop dan hitung ulang jam selesai
            foreach ($jadwalsToUpdate as $jadwal) {
                $jam_mulai = Carbon::parse($jadwal->jam_mulai);
                
                $jam_selesai_baru = $jam_mulai->clone()
                                ->addHours((int) substr($durasiBaru, 0, 2))
                                ->addMinutes((int) substr($durasiBaru, 3, 2))
                                ->addSeconds((int) substr($durasiBaru, 6, 2));

                // Update jam selesai di database
                $jadwal->jam_selesai = $jam_selesai_baru->format('H:i:s');
                $jadwal->save(); 
            }
        }

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil diperbarui!');
    }
}