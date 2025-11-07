<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    /**
     * Tampilkan halaman "Tiket Saya".
     * Ini adalah implementasi dari kueri "Contoh penggunaan real ketika print tiket" (Hal. 12)
     */
    public function myTickets()
    {
        $reservasis = Reservasi::where('user_id', Auth::id())
            ->with([
                'tiket',
                'tiket.jadwal.film', // JOIN ke jadwal, lalu ke film
                'tiket.jadwal.studio', // JOIN ke jadwal, lalu ke studio
                'tiket.kursi' // JOIN ke kursi
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('my-tickets', ['reservasis' => $reservasis]);
    }
}