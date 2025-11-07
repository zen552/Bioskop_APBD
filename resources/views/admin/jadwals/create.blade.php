@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Buat Jadwal Tayang Baru') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.jadwals.store') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="id_film" class="col-md-4 col-form-label text-md-end">Pilih Film</label>
                            <div class="col-md-6">
                                <select name="id_film" id="id_film" class="form-select @error('id_film') is-invalid @enderror" required>
                                    <option value="">-- Pilih Film --</option>
                                    @foreach($films as $film)
                                        <option value="{{ $film->id_film }}" {{ old('id_film') == $film->id_film ? 'selected' : '' }}>
                                            {{ $film->judul }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_film')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="id_studio" class="col-md-4 col-form-label text-md-end">Pilih Studio</label>
                            <div class="col-md-6">
                                <select name="id_studio" id="id_studio" class="form-select @error('id_studio') is-invalid @enderror" required>
                                    <option value="">-- Pilih Studio --</option>
                                    @foreach($studios as $studio)
                                        <option value="{{ $studio->id_studio }}" {{ old('id_studio') == $studio->id_studio ? 'selected' : '' }}>
                                            {{ $studio->nama_studio }} (Kapasitas: {{ $studio->kapasitas }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_studio')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tanggal_penayangan" class="col-md-4 col-form-label text-md-end">Tanggal Tayang</label>
                            <div class="col-md-6">
                                <input id="tanggal_penayangan" type="date" class="form-control @error('tanggal_penayangan') is-invalid @enderror" name="tanggal_penayangan" value="{{ old('tanggal_penayangan', date('Y-m-d')) }}" required>
                                @error('tanggal_penayangan')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="jam_mulai" class="col-md-4 col-form-label text-md-end">Jam Mulai</label>
                            <div class="col-md-6">
                                <input id="jam_mulai" type="time" class="form-control @error('jam_mulai') is-invalid @enderror" name="jam_mulai" value="{{ old('jam_mulai', '19:00') }}" required>
                                @error('jam_mulai')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="harga" class="col-md-4 col-form-label text-md-end">Harga Tiket</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input id="harga" type="number" class="form-control @error('harga') is-invalid @enderror" name="harga" value="{{ old('harga', '50000') }}" required min="0">
                                </div>
                                @error('harga')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-danger">
                                    Simpan Jadwal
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