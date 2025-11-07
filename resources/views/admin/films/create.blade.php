@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Tambah Film Baru') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.films.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="judul" class="col-md-4 col-form-label text-md-end">Judul Film</label>
                            <div class="col-md-6">
                                <input id="judul" type="text" class="form-control @error('judul') is-invalid @enderror" name="judul" value="{{ old('judul') }}" required>
                                @error('judul')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="genre" class="col-md-4 col-form-label text-md-end">Genre</label>
                            <div class="col-md-6">
                                <input id="genre" type="text" class="form-control @error('genre') is-invalid @enderror" name="genre" value="{{ old('genre') }}" required>
                                @error('genre')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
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
                                <input id="durasi" type="time" class="form-control @error('durasi') is-invalid @enderror" name="durasi" value="{{ old('durasi', '02:00:00') }}" required step="1">
                                <small class="text-white-50">Format: Jam:Menit:Detik (HH:MM:SS)</small>
                                @error('durasi')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="poster" class="col-md-4 col-form-label text-md-end">Poster Film</label>
                            <div class="col-md-6">
                                <input id="poster" type="file" class="form-control @error('poster') is-invalid @enderror" name="poster" required>
                                @error('poster')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-danger">
                                    Simpan Film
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