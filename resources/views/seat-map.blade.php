@extends('layouts.app') {{-- Atau layouts.app, sesuaikan dengan layout utamamu --}}

@push('styles')
<style>
    .seat-map-wrapper {
        max-width: 600px; /* Atur lebar maksimal grid kursi */
        margin-left: auto;
        margin-right: auto;
    }
    .seat {
        width: 35px; /* Ukuran kotak kursi */
        height: 35px;
        margin: 4px;
        border-radius: 5px;
        background-color: #dee2e6; /* Warna "Tersedia" */
        color: #212529;
        font-size: 11px;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s, transform 0.1s;
    }
    .seat:hover:not(.occupied):not(.selected) {
        background-color: #adb5bd; /* Hover "Tersedia" */
        transform: scale(1.1);
    }
    .seat.occupied {
        background-color: #6c757d; /* Warna "Terjual" */
        color: white;
        cursor: not-allowed;
        opacity: 0.7;
    }
    .seat.selected {
        background-color: #dc3545; /* Warna "Pilihanmu" (Merah) */
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.7);
    }
    .screen {
        /* Ini adalah grafis "Layar Bioskop" */
        width: 80%;
        height: 8px;
        background-color: #f8f9fa; /* Warna layar (putih) */
        margin: 0 auto 30px auto;
        border-radius: 0 0 20px 20px;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.4);
    }
    /* Untuk grouping kursi (A1-A5, A6-A10) */
    .seat-row {
        display: flex;
        justify-content: center;
        flex-wrap: nowrap;
    }
    .seat-group {
        display: flex;
    }
    .seat-gap {
        width: 30px; /* Jarak antar grup kursi */
    }
    /* Style untuk Legenda */
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h1 class="h3 mb-1">{{ $jadwal->film->judul }}</h1>
        <p class="mb-0 fs-5 fw-bold">{{ $jadwal->studio->nama_studio }}</p>
        <p class="text-muted">
            {{ \Carbon\Carbon::parse($jadwal->tanggal_penayangan)->isoFormat('dddd, D MMMM Y') }} | {{ date('H:i', strtotime($jadwal->jam_mulai)) }}
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    
                    <div class="screen" title="Layar Bioskop"></div>
                    <p class="text-white-50 small mb-4">LAYAR BIOSKOP</p>

                    <div class="d-flex justify-content-center gap-4 mb-4">
                        <div class="legend-item">
                            <div class="seat" style="background-color: #dee2e6; cursor: default;"></div>
                            <span>Tersedia</span>
                        </div>
                        <div class="legend-item">
                            <div class="seat selected" style="cursor: default;"></div>
                            <span>Pilihanmu</span>
                        </div>
                        <div class="legend-item">
                            <div class="seat occupied" style="cursor: default;"></div>
                            <span>Terjual</span>
                        </div>
                    </div>

                    <div class="seat-map-wrapper" id="seat-map-container">
                        @php
                            // Mengelompokkan kursi berdasarkan baris (cth: 'A', 'B', 'C')
                            $kursiByRow = $studio->kursi->sortBy('no_kursi', SORT_NATURAL)->groupBy(function($item) {
                                return substr($item->no_kursi, 0, 1); // Ambil huruf pertama (A, B, C)
                            });
                        @endphp

                        @foreach($kursiByRow as $row => $kursis)
                            <div class="seat-row">
                                @php
                                    $group1 = $kursis->take(5);
                                    $group2 = $kursis->skip(5);
                                @endphp
                                <div class="seat-group">
                                    @foreach($group1 as $kursi)
                                        @php
                                            $isOccupied = in_array($kursi->id_kursi, $occupiedSeats);
                                        @endphp
                                        <div class="seat {{ $isOccupied ? 'occupied' : '' }}" 
                                             data-id-kursi="{{ $kursi->id_kursi }}" 
                                             data-no-kursi="{{ $kursi->no_kursi }}">
                                            {{ $kursi->no_kursi }}
                                        </div>
                                    @endforeach
                                </div>
                                <div class="seat-gap"></div> <div class="seat-group">
                                    @foreach($group2 as $kursi)
                                        @php
                                            $isOccupied = in_array($kursi->id_kursi, $occupiedSeats);
                                        @endphp
                                        <div class="seat {{ $isOccupied ? 'occupied' : '' }}" 
                                             data-id-kursi="{{ $kursi->id_kursi }}" 
                                             data-no-kursi="{{ $kursi->no_kursi }}">
                                            {{ $kursi->no_kursi }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <form action="{{ route('book.checkout') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="id_jadwal" value="{{ $jadwal->id_jadwal }}">
                <div id="hidden-inputs-container"></div>

                <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
                    <div class="card-body p-4">
                        <h5 class="card-title fs-4">Detail Pesanan</h5>
                        <hr>
                        <div id="summary-empty" class="text-muted text-center py-3">
                            Silakan pilih kursi Anda.
                        </div>
                        <div id="summary-details" class="d-none">
                            <div class="mb-2">
                                <strong class="text-muted">Kursi Dipilih:</strong>
                                <div id="selected-seats-list" class="fw-bold fs-5" style="word-wrap: break-word;"></div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-5">Total Harga:</span>
                                <span id="total-price" class="fs-4 fw-bold text-danger">Rp 0</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg w-100 mt-4" id="checkout-btn" disabled>
                            Booking & Bayar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const seatMap = document.getElementById('seat-map-container');
        const summaryDetails = document.getElementById('summary-details');
        const summaryEmpty = document.getElementById('summary-empty');
        const selectedSeatsList = document.getElementById('selected-seats-list');
        const totalPriceEl = document.getElementById('total-price');
        const checkoutBtn = document.getElementById('checkout-btn');
        const hiddenInputsContainer = document.getElementById('hidden-inputs-container');

        const hargaPerTiket = {{ $jadwal->harga }};
        const selectedSeats = new Map(); 

        seatMap.addEventListener('click', function (e) {
            if (e.target.classList.contains('seat') && !e.target.classList.contains('occupied')) {
                const seat = e.target;
                const idKursi = seat.dataset.idKursi;
                const noKursi = seat.dataset.noKursi;

                if (selectedSeats.has(idKursi)) {
                    selectedSeats.delete(idKursi);
                    seat.classList.remove('selected');
                } else {
                    selectedSeats.set(idKursi, noKursi);
                    seat.classList.add('selected');
                }
                
                updateSummaryAndForm();
            }
        });

        function updateSummaryAndForm() {
            hiddenInputsContainer.innerHTML = '';
            
            if (selectedSeats.size === 0) {
                summaryEmpty.classList.remove('d-none');
                summaryDetails.classList.add('d-none');
                checkoutBtn.disabled = true;
                selectedSeatsList.textContent = '';
                totalPriceEl.textContent = 'Rp 0';
            } else {
                summaryEmpty.classList.add('d-none');
                summaryDetails.classList.remove('d-none');
                checkoutBtn.disabled = false;

                let seatNumbers = [];
                let totalHarga = 0;

                selectedSeats.forEach((noKursi, idKursi) => {
                    seatNumbers.push(noKursi);
                    totalHarga += hargaPerTiket;

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'kursi_ids[]';
                    input.value = idKursi;
                    hiddenInputsContainer.appendChild(input);
                });

                selectedSeatsList.textContent = seatNumbers.join(', ');
                totalPriceEl.textContent = 'Rp ' + totalHarga.toLocaleString('id-ID');
            }
        }
    });
</script>
@endpush