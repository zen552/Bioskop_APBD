@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit Jadwal Tayang') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.jadwals.update', $jadwal->id_jadwal) }}">
                        @csrf
                        @method('PUT') <div class="row mb-3">
                            <label for="id_film" class="col-md-4 col-form-label text-md-end">Pilih Film</label>
                            <div class="col-md-6">
                                <select name="id_film" id="id_film" class="form-select" required>
                                    @foreach($films as $film)
                                        <option value="{{ $film->id_film }}" 
                                            {{ old('id_film', $jadwal->id_film) == $film->id_film ? 'selected' : '' }}>
                                            {{ $film->judul }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="id_studio" class="col-md-4 col-form-label text-md-end">Pilih Studio</label>
                            <div class="col-md-6">
                                <select name="id_studio" id="id_studio" class="form-select" required>
                                    @foreach($studios as $studio)
                                        <option value="{{ $studio->id_studio }}" 
                                            {{ old('id_studio', $jadwal->id_studio) == $studio->id_studio ? 'selected' : '' }}>
                                            {{ $studio->nama_studio }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tanggal_penayangan" class="col-md-4 col-form-label text-md-end">Tanggal Tayang</label>
                            <div class="col-md-6">
                                <input id="tanggal_penayangan" type="date" class="form-control" name="tanggal_penayangan" 
                                       value="{{ old('tanggal_penayangan', $jadwal->tanggal_penayangan) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="jam_mulai" class="col-md-4 col-form-label text-md-end">Jam Mulai</label>
                            <div class="col-md-6">
                                <input id="jam_mulai" type="time" class="form-control" name="jam_mulai" 
                                       value="{{ old('jam_mulai', date('H:i', strtotime($jadwal->jam_mulai))) }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="harga" class="col-md-4 col-form-label text-md-end">Harga Tiket</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input id="harga" type="number" class="form-control" name="harga" 
                                           value="{{ old('harga', $jadwal->harga) }}" required min="0">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-danger">
                                    Update Jadwal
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