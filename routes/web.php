<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReservasiController;
// 1. TAMBAHKAN CONTROLLER ADMIN INI
use App\Http\Controllers\Admin\FilmController as AdminFilmController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE UNTUK PENGGUNA PUBLIK (USER BIASA) ---
Route::get('/', [FilmController::class, 'index'])->name('home');
Route::get('/movie/{id_film}', [JadwalController::class, 'showMovieSchedules'])->name('movie.detail');

// Rute Autentikasi (Login, Register, dll.)
Auth::routes();

// --- RUTE UNTUK PENGGUNA YANG SUDAH LOGIN ---
Route::middleware(['auth'])->group(function () {
    
    // Halaman Peta Kursi (Seat Map)
    Route::get('/book/seats/{id_jadwal}', [BookingController::class, 'showSeatMap'])->name('book.seats');

    // Proses Booking (Membuat Reservasi & Tiket)
    Route::post('/book/checkout', [BookingController::class, 'storeReservation'])->name('book.checkout');

    // Halaman "Tiket Saya"
    Route::get('/my-tickets', [ReservasiController::class, 'myTickets'])->name('my.tickets');

    // Rute /home bawaan (jika masih diperlukan)
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
});


// -----------------------------------------------------------------
// -----------------------------------------------------------------
// --- RUTE KHUSUS UNTUK ADMIN ---
// -----------------------------------------------------------------
// -----------------------------------------------------------------
// Dilindungi oleh middleware 'auth' (harus login) DAN 'admin' (harus admin)
// URL-nya akan diawali /admin (cth: .../admin/films)
// Nama Rutenya akan diawali admin. (cth: admin.films.create)

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Arahkan /admin ke halaman list film
    Route::get('/', function () {
        return redirect()->route('admin.films.index');
    });
    
    // Rute untuk mengelola Film (CRUD)
    Route::get('/films', [AdminFilmController::class, 'index'])->name('films.index');
    Route::get('/films/create', [AdminFilmController::class, 'create'])->name('films.create');
    Route::post('/films', [AdminFilmController::class, 'store'])->name('films.store');
    // (Nanti bisa ditambahkan edit, update, delete di sini)
    
    // --- TAMBAHKAN 2 BARIS INI ---
    Route::get('/films/{film}/edit', [AdminFilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [AdminFilmController::class, 'update'])->name('films.update');
    // --------------------------------

    // --- Rute Kelola Jadwal ---
    Route::get('/jadwals', [AdminJadwalController::class, 'index'])->name('jadwals.index');
    Route::get('/jadwals/create', [AdminJadwalController::class, 'create'])->name('jadwals.create');
    Route::post('/jadwals', [AdminJadwalController::class, 'store'])->name('jadwals.store');
    
    // --- TAMBAHKAN 2 BARIS INI ---
    Route::get('/jadwals/{jadwal}/edit', [AdminJadwalController::class, 'edit'])->name('jadwals.edit');
    Route::put('/jadwals/{jadwal}', [AdminJadwalController::class, 'update'])->name('jadwals.update');
    
});