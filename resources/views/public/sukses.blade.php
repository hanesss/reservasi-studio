{{--
  Modul View: public/sukses.blade.php
  Deskripsi : Halaman bukti reservasi berhasil setelah konfirmasi, dilengkapi
              ringkasan transaksi dan tombol cetak bukti DomPDF.
  Author    : Hanif Isma Nugraha
  Version   : 2.0 (Clean UI, tombol salin kode, & pemisahan CSS/JS)
  Updated   : 2026-12-30
--}}
@extends('layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/booking.css') }}" rel="stylesheet">
    <link href="{{ asset('css/konfirmasi.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sukses.css') }}" rel="stylesheet">
@endpush

@php
    // Pemetaan fleksibel — sesuaikan jika nama kolom/relasi di controller berbeda
    $kodeBooking   = $reservasi->id_reservasi ?? $reservasi->kode_booking ?? ('RSV-' . $reservasi->id);
    $namaPelanggan = $reservasi->pelanggan?->nama_pelanggan ?? $reservasi->pelanggan?->nama ?? $reservasi->nama_pelanggan ?? '-';
    $noHp          = $reservasi->pelanggan?->no_hp ?? $reservasi->no_hp ?? '-';
    $studioData    = $reservasi->studio ?? $studio ?? null;

    $jamMulaiClean = substr($reservasi->jam_mulai, 0, 5);
    $durasi        = (int) $reservasi->durasi;
    $totalBiaya    = $reservasi->total_biaya ?? $reservasi->total_harga ?? ($studioData ? $studioData->harga_per_jam * $durasi : 0);

    $tglFormat     = \Carbon\Carbon::parse($reservasi->tanggal)->locale('id')->translatedFormat('l, d F Y');
    $mulaiObj      = \Carbon\Carbon::createFromFormat('H:i', $jamMulaiClean);
    $selesaiObj    = $mulaiObj->copy()->addHours($durasi);
    $lintasHari    = $selesaiObj->format('Y-m-d') !== $mulaiObj->format('Y-m-d');
    $rentangJam    = $jamMulaiClean . ' – ' . $selesaiObj->format('H:i') . ' WIB' . ($lintasHari ? ' (+1)' : '');
    $statusTeks    = $reservasi->status ?? 'Tercatat';
@endphp

@section('content')
<div class="booking-page py-2 pb-5">
    <div class="success-shell">

        {{-- Stepper (Semua Tahap Selesai) --}}
        <div class="d-flex justify-content-center mb-4">
            <div class="booking-stepper" aria-label="Tahapan pemesanan selesai">
                <div class="step-indicator completed">
                    <span class="step-dot"><i class="bi bi-check-lg"></i></span>
                    <span>Isi Form</span>
                </div>
                <span class="step-line completed"></span>
                <div class="step-indicator completed">
                    <span class="step-dot"><i class="bi bi-check-lg"></i></span>
                    <span>Konfirmasi</span>
                </div>
                <span class="step-line completed"></span>
                <div class="step-indicator completed">
                    <span class="step-dot"><i class="bi bi-check-lg"></i></span>
                    <span>Selesai</span>
                </div>
            </div>
        </div>

        {{-- Kartu Bukti Reservasi --}}
        <div class="booking-card p-4 p-md-5">

            {{-- Header Sukses --}}
            <div class="text-center mb-4">
                <div class="success-hero-icon mb-3">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h1 class="booking-title h2 mb-2">Reservasi Berhasil!</h1>
                <p class="text-muted small mb-0">
                    Jadwal studio kamu sudah tercatat di sistem. Cetak atau unduh bukti PDF di bawah sebagai tanda reservasi.
                </p>
            </div>

            {{-- Highlight Kode Booking --}}
            <div class="success-code-box d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <div>
                    <div class="success-code-label mb-1">Kode Booking</div>
                    <div class="success-code-value" id="kodeBookingText">{{ $kodeBooking }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill summary-status-badge px-3 py-2">{{ $statusTeks }}</span>
                    <button type="button" id="copyKodeBtn" class="btn btn-copy-code">
                        <i class="bi bi-copy me-1"></i> Salin
                    </button>
                </div>
            </div>

            {{-- Ringkasan Studio --}}
            @if($studioData)
                <div class="studio-highlight-box mb-3">
                    <div class="summary-icon-box">
                        <i class="bi bi-soundwave"></i>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge rounded-pill studio-badge-code px-2 py-1">{{ $studioData->id_studio }}</span>
                            <span class="badge bg-white text-secondary border rounded-pill px-2 py-1 small fw-semibold">
                                {{ $studioData->tipe_ruangan }}
                            </span>
                        </div>
                        <div class="fw-bold text-dark fs-6">{{ $studioData->nama_studio }}</div>
                    </div>
                </div>
            @endif

            {{-- Detail Pelanggan & Jadwal --}}
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="info-tile">
                        <div class="info-tile-label">Nama Penyewa</div>
                        <div class="info-tile-value">{{ $namaPelanggan }}</div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="info-tile">
                        <div class="info-tile-label">Nomor HP / WhatsApp</div>
                        <div class="info-tile-value">{{ $noHp }}</div>
                    </div>
                </div>
                <div class="col-sm-5">
                    <div class="info-tile">
                        <div class="info-tile-label">Tanggal Sesi</div>
                        <div class="info-tile-value">{{ $tglFormat }}</div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="info-tile">
                        <div class="info-tile-label">Waktu</div>
                        <div class="info-tile-value">{{ $rentangJam }}</div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="info-tile">
                        <div class="info-tile-label">Durasi</div>
                        <div class="info-tile-value">{{ $durasi }} Jam</div>
                    </div>
                </div>
            </div>

            <div class="ticket-divider"></div>

            {{-- Total Pembayaran --}}
            <div class="success-total-bar d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
                <div>
                    <div class="success-total-label">Total Pembayaran</div>
                    @if($studioData)
                        <div class="text-muted small">
                            Rp {{ number_format($studioData->harga_per_jam, 0, ',', '.') }} &times; {{ $durasi }} jam
                        </div>
                    @endif
                </div>
                <div class="success-total-value">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </div>
            </div>

            {{-- Tombol Aksi Utama (DomPDF & Navigasi) --}}
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2 mb-4">
                <a href="{{ route('booking.cetak', $reservasi) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-pdf-download text-center">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Bukti Reservasi
                </a>
                <a href="{{ url('/') }}" class="btn btn-success-home text-center">
                    <i class="bi bi-house me-1"></i> Kembali ke Beranda
                </a>
            </div>

            {{-- Info Tambahan --}}
            <div class="success-helper-note d-flex align-items-start gap-2">
                <i class="bi bi-info-circle-fill text-primary mt-1 flex-shrink-0"></i>
                <div>
                    Simpan file PDF atau catat kode booking <strong>{{ $kodeBooking }}</strong>, lalu tunjukkan kepada petugas saat tiba di lokasi studio.
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ url('/booking') }}" class="success-link-muted">
                    <i class="bi bi-plus-circle me-1"></i> Buat Reservasi Lain
                </a>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('js/sukses.js') }}"></script>
@endsection