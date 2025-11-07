<?php

namespace Database\Seeders;

// Tambahkan use statement ini di atas
use App\Models\Film;
use App\Models\Studio;
use App\Models\Kursi;
use App\Models\Jadwal;
use App\Models\User; // Opsional, untuk buat user admin
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Untuk hash password

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. (Opsional) Buat 1 user admin untuk tes
        User::create([
            'nama' => 'Admin User',
            'email' => 'admin@bioskop.com',
            'no_hp' => '081234567890',
            'password' => Hash::make('password') // passwordnya: "password"
        ]);

        // 2. Buat 2 Film
        $film1 = Film::create([
            'judul' => 'Petualangan di Negeri Awan',
            'genre' => 'Fantasi, Petualangan',
            'durasi' => '02:15:00'
        ]);
        
        $film2 = Film::create([
            'judul' => 'Misteri Rumah Tua',
            'genre' => 'Horor, Thriller',
            'durasi' => '01:45:00'
        ]);

        // 3. Buat 1 Studio
        $studio1 = Studio::create([
            'nama_studio' => 'Studio 1',
            'kapasitas' => 50 // 5 baris x 10 kursi
        ]);

        // 4. Buat Kursi untuk Studio 1 (A1-A10, B1-B10, ..., E1-E10)
        $baris = ['A', 'B', 'C', 'D', 'E'];
        foreach ($baris as $b) {
            for ($i = 1; $i <= 10; $i++) {
                Kursi::create([
                    'id_studio' => $studio1->id_studio,
                    'no_kursi' => $b . $i
                ]);
            }
        }

        // 5. Buat Jadwal Tayang
        // Jadwal Film 1 (Besok)
        Jadwal::create([
            'id_film' => $film1->id_film,
            'id_studio' => $studio1->id_studio,
            'tanggal_penayangan' => now()->addDay()->format('Y-m-d'), // Jadwal untuk BESOK
            'jam_mulai' => '19:00:00',
            'jam_selesai' => '21:15:00',
            'harga' => 50000
        ]);

        // Jadwal Film 2 (Besok)
        Jadwal::create([
            'id_film' => $film2->id_film,
            'id_studio' => $studio1->id_studio,
            'tanggal_penayangan' => now()->addDay()->format('Y-m-d'), // Jadwal untuk BESOK
            'jam_mulai' => '21:30:00',
            'jam_selesai' => '23:15:00',
            'harga' => 50000
        ]);
        
        // Jadwal Film 1 (Lusa)
        Jadwal::create([
            'id_film' => $film1->id_film,
            'id_studio' => $studio1->id_studio,
            'tanggal_penayangan' => now()->addDays(2)->format('Y-m-d'), // Jadwal untuk LUSA
            'jam_mulai' => '19:00:00',
            'jam_selesai' => '21:15:00',
            'harga' => 50000
        ]);
    }
}