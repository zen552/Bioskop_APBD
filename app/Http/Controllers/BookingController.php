<?php

namespace App\Http\Controllers;

// PASTIKAN SEMUA 'use' STATEMENT INI ADA
use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Reservasi;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
// JANGAN LUPA 'use Controller' INI
use App\Http\Controllers\Controller; 

class BookingController extends Controller
{
    /**
     * Tampilkan peta kursi (Seat Map).
     * Ini adalah implementasi dari kueri "Melihat Kursi Tersedia" (Hal. 13)
     */
    public function showSeatMap($id_jadwal)
    {
        // Ambil data jadwal, studio, dan semua kursi di studio itu
        $jadwal = Jadwal::with('studio.kursi')->findOrFail($id_jadwal);
        
        // Ambil ID semua kursi yang SUDAH DIPESAN untuk jadwal ini
        // Ini adalah logika kueri dari Halaman 13
        $occupiedSeats = Tiket::where('id_jadwal', $id_jadwal)
            ->pluck('id_kursi')
            ->toArray(); // Jadikan array [5, 12, 13]

        // Kirim data ke view 'seat-map.blade.php'
        return view('seat-map', [
            'jadwal' => $jadwal,
            'studio' => $jadwal->studio,
            'occupiedSeats' => $occupiedSeats
        ]);
    }

    /**
     * Proses checkout dan simpan reservasi.
     * Ini adalah logika terpenting.
     */
    public function storeReservation(Request $request)
    {
        // 1. Validasi input dari form
        $request->validate([
            'id_jadwal' => 'required|exists:jadwals,id_jadwal',
            'kursi_ids' => 'required|array|min:1', // Pastikan 'kursi_ids' ada dan minimal 1
            'kursi_ids.*' => 'exists:kursis,id_kursi', // Pastikan setiap kursi ada di database
        ]);

        $id_jadwal = $request->id_jadwal;
        $kursi_ids = $request->kursi_ids;
        $jadwal = Jadwal::findOrFail($id_jadwal);

        // 2. Gunakan Database Transaction
        // Ini memastikan jika ada 1 tiket gagal, semua pesanan dibatalkan
        try {
            DB::beginTransaction();

            // 3. Buat record Reservasi (header transaksinya)
            $reservasi = Reservasi::create([
                'user_id' => Auth::id(), // Ambil ID user yang sedang login
                'tanggal_reservasi' => now(),
            ]);

            // 4. Loop dan buat record Tiket untuk setiap kursi yang dipilih
            foreach ($kursi_ids as $id_kursi) {
                // Cek sekali lagi agar tidak double book
                $isOccupied = Tiket::where('id_jadwal', $id_jadwal)
                                  ->where('id_kursi', $id_kursi)
                                  ->exists();
                
                if ($isOccupied) {
                    // Jika kursi tiba-tiba dipesan orang lain, batalkan
                    throw new \Exception("Maaf, salah satu kursi sudah dipesan orang lain. Silakan coba lagi.");
                }

                Tiket::create([
                    'id_reservasi' => $reservasi->id_reservasi,
                    'id_jadwal' => $id_jadwal,
                    'id_kursi' => $id_kursi,
                ]);
            }

            // 5. (Opsional) Buat record Pembayaran di sini
            // ...

            // 6. Jika semua sukses, simpan perubahan
            DB::commit();

            // Arahkan ke halaman "Tiket Saya" dengan pesan sukses
            return redirect()->route('my.tickets')->with('success', 'Reservasi berhasil! Ini tiket Anda.');

        } catch (\Exception $e) {
            // 7. Jika ada error, batalkan semua
            DB::rollBack();
            // Kembalikan ke halaman sebelumnya dengan pesan error
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}