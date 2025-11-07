@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Tiket Saya</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="accordion" id="reservasiAccordion">
        @forelse($reservasis as $index => $reservasi)
            <div class="accordion-item mb-3 shadow-sm border-0" style="border-radius: .5rem; overflow: hidden;">
                <h2 class="accordion-header" id="heading-{{ $reservasi->id_reservasi }}">
                    
                    <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}" 
                            type="button" data-bs-toggle="collapse" 
                            data-bs-target="#collapse-{{ $reservasi->id_reservasi }}" 
                            aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                            aria-controls="collapse-{{ $reservasi->id_reservasi }}">
                        
                        <div class="d-flex justify-content-between w-100 align-items-center">
                            
                            <div style="min-width: 0;"> <span class="fw-bold fs-5">Reservasi Pelanggan:</span>
                                <span class="ms-2 text-muted text-truncate" title="{{ $reservasi->tiket->first()->jadwal->film->judul }}">
                                    {{ $reservasi->tiket->first()->jadwal->film->judul }}
                                </span>
                            </div>

                            <span class="text-muted text-nowrap ms-3 me-3">
                                Dipesan: {{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->isoFormat('D MMM Y') }}
                            </span>
                        </div>
                    </button>
                    </h2>
                
                <div id="collapse-{{ $reservasi->id_reservasi }}" 
                     class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" 
                     aria-labelledby="heading-{{ $reservasi->id_reservasi }}" 
                     data-bs-parent="#reservasiAccordion">
                    
                    <div class="accordion-body bg-light">
                        
                        @foreach($reservasi->tiket as $tiket)
                            <div class="card mb-3 border-0">
                                <div class="row g-0">
                                    <div class="col-md-9">
                                        <div class="card-body">
                                            <h4 class="card-title text-danger mb-1">{{ $tiket->jadwal->film->judul }}</h4>
                                            <p class="card-text mb-1">
                                                <strong>{{ $tiket->jadwal->studio->nama_studio }}</strong>
                                            </p>
                                            <p class="card-text mb-1">
                                                {{ \Carbon\Carbon::parse($tiket->jadwal->tanggal_penayangan)->isoFormat('dddd, D MMMM Y') }}
                                            </p>
                                            <p class="card-text">
                                                Jam: <strong>{{ date('H:i', strtotime($tiket->jadwal->jam_mulai)) }}</strong>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 bg-dark text-white d-flex align-items-center justify-content-center p-3 text-center" 
                                         style="border-radius: 0 .5rem .5rem 0;">
                                        <div>
                                            <div class="text-white-50 small">KURSI</div>
                                            <div class="display-4 fw-bolder">{{ $tiket->kursi->no_kursi }}</div>
                                            <div class="fw-bold">Rp {{ number_format($tiket->jadwal->harga, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        @empty
            <div class="card text-center border-0 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-muted fs-4">Anda belum memiliki tiket.</p>
                    <a href="{{ route('home') }}" class="btn btn-danger btn-lg mt-3">Cari Film Sekarang</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection