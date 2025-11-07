@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Kelola Film</h1>
        <a href="{{ route('admin.films.create') }}" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Film Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 10%;">Poster</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($films as $film)
                        <tr>
                            <td>
                                <img src="{{ $film->poster_url }}" alt="{{ $film->judul }}" class="img-fluid rounded" style="width: 60px; aspect-ratio: 2/3; object-fit: cover;">
                            </td>
                            <td class="fw-bold">{{ $film->judul }}</td>
                            <td>{{ $film->genre }}</td>
                            <td>{{ $film->durasi }}</td>
                            <td>
                                <a href="{{ route('admin.films.edit', $film->id_film) }}" class="btn btn-sm btn-outline-light">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data film.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection