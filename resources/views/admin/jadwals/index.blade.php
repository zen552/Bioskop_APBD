@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">Kelola Jadwal Tayang</h1>
        <a href="{{ route('admin.jadwals.create') }}" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal Baru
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
                        <th>Film</th>
                        <th>Studio</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td class="fw-bold">{{ $jadwal->film->judul }}</td>
                            <td>{{ $jadwal->studio->nama_studio }}</td>
                            <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_penayangan)->isoFormat('dddd, D MMM Y') }}</td>
                            <td class="fw-bold">{{ date('H:i', strtotime($jadwal->jam_mulai)) }}</td>
                            <td>Rp {{ number_format($jadwal->harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.jadwals.edit', $jadwal->id_jadwal) }}" class="btn btn-sm btn-outline-light">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection