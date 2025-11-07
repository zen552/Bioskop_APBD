@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Film: {{ $film->judul }}</div>

                <div class="card-body">
                    
                    <form method="POST" action="{{ route('admin.films.update', $film->id_film) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="row mb-3">
                            <label for="judul" class="col-md-4 col-form-label text-md-end">Judul Film</label>
                            <div class="col-md-6">
                                <input id="judul" type="text" class="form-control" name="judul" value="{{ old('judul', $film->judul) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="genre" class="col-md-4 col-form-label text-md-end">Genre</label>
                            <div class="col-md-6">
                                <input id="genre" type="text" class="form-control" name="genre" value="{{ old('genre', $film->genre) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tahun_terbit" class="col-md-4 col-form-label text-md-end">Tahun Terbit</label>
                            <div class="col-md-6">
                                <input id="tahun_terbit" type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" name="tahun_terbit" 
                                    value="{{ old('tahun_terbit', $film->tahun_terbit ?? date('Y')) }}" required>
                                @error('tahun_terbit')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label for="durasi" class="col-md-4 col-form-label text-md-end">Durasi</label>
                            <div class="col-md-6">
                                <input id="durasi" type="time" class="form-control" name="durasi" value="{{ old('durasi', $film->durasi) }}" required step="1">
                                <small class="text-white-50">Format: Jam:Menit:Detik (HH:MM:SS)</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="poster" class="col-md-4 col-form-label text-md-end">Poster Baru (Opsional)</label>
                            <div class="col-md-6">
                                <input id="poster" type="file" class="form-control" name="poster">
                                <small class="text-white-50">Kosongkan jika tidak ingin ganti poster.</small>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">Poster Saat Ini</label>
                            <div class="col-md-6">
                                <img src="{{ $film->poster_url }}" alt="{{ $film->judul }}" class="img-fluid rounded" style="width: 100px;">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-danger">
                                    Update Film
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection