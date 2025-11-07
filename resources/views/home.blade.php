@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 fw-bold">Now Playing</h1>

    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
        @forelse($films as $film)
            <div class="col">
                <div class="card h-100"> 
                    <a href="{{ route('movie.detail', $film->id_film) }}" class="text-decoration-none text-white">
                        <img src="{{ $film->poster_url }}" 
                            class="card-img-top" alt="{{ $film->judul }}" style="aspect-ratio: 2/3; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title text-truncate fw-bold" title="{{ $film->judul }}">{{ $film->judul }}</h5>
                            <p class="card-text text-white-50 small">
                                <span class="fw-bold">{{ $film->tahun_terbit }}</span> | {{ $film->genre }}
                            </p>
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary text-center">
                    Belum ada film yang tayang saat ini. (Silakan jalankan Seeder)
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection