@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $film->poster_url }}" 
                 alt="{{ $film->judul }}" class="img-fluid rounded shadow-lg w-100">
        </div>
        
        <div class="col-md-8">
            <h1 class="display-4">{{ $film->judul }}</h1>
            <p class="lead text-muted">{{ $film->tahun_terbit }} | {{ $film->genre }} | {{ $film->durasi }}</p>
            
            <h2 class="mt-5 mb-3">Pilih Jadwal</h2>

            @forelse($jadwalsPerTanggal as $tanggal => $jadwals)
                <div class="mb-4">
                    <h4 class="mb-3">{{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}</h4>
                    
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($jadwals as $jadwal)
                            <a href="{{ route('book.seats', $jadwal->id_jadwal) }}" 
                               class="btn btn-outline-dark" style="min-width: 120px; text-align: left;">
                                <div class="fs-5 fw-bold">{{ date('H:i', strtotime($jadwal->jam_mulai)) }}</div>
                                <div class="small">{{ $jadwal->studio->nama_studio }}</div>
                                <div class="small fw-bold">Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="alert alert-secondary">
                    Jadwal untuk film ini belum tersedia.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection