<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film; // <-- 1. Tambahkan ini

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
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