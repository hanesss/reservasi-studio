{{--
  Modul View: public/konfirmasi.blade.php
  Deskripsi : Halaman pengecekan ulang detail jadwal dan total biaya sebelum
              reservasi pelanggan disimpan ke database.
  Author    : Hanif Isma Nugraha
  Version   : 2.1 (Fix pembacaan array $data dari BookingController@konfirmasi)
  Updated   : 2026-12-30
--}}
@extends('layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/booking.css') }}" rel="stylesheet">
    <link href="{{ asset('css/konfirmasi.css') }}" rel="stylesheet">
@endpush

@php
    // Bongkar isi array $data yang dikirim dari compact('data', 'studio', 'totalBiaya')
    $nama_pelanggan = $data['nama_pelanggan'];
    $no_hp          = $data['no_hp'];
    $tanggal        = $data['tanggal'];
    $jam_mulai      = $data['jam_mulai'];
    $durasi         = (int) $data['durasi'];

    // Format tanggal & rentang jam selesai agar rapi dalam Bahasa Indonesia
    $jamMulaiClean  = substr($jam_mulai, 0, 5);
    $tglFormat      = \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y');
    $mulaiObj       = \Carbon\Carbon::createFromFormat('H:i', $jamMulaiClean);
    $selesaiObj     = $mulaiObj->copy()->addHours($durasi);
    $lintasHari     = $selesaiObj->format('Y-m-d') !== $mulaiObj->format('Y-m-d');
    $rentangJam     = $jamMulaiClean . ' – ' . $selesaiObj->format('H:i') . ' WIB' . ($lintasHari ? ' (+1)' : '');
@endphp

@section('content')
<div class="booking-page py-2 pb-5">

    {{-- Header & Stepper --}}
    <div class="mb-4">
        <a href="{{ url('/booking?studio_id=' . $studio->id) }}" class="booking-back-link mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Form Reservasi
        </a>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <h1 class="booking-title h2 mb-1">Konfirmasi Pemesanan</h1>
                <p class="text-muted small mb-0">Periksa kembali seluruh data reservasi sebelum menyimpan pesananmu.</p>
            </div>

            <div class="booking-stepper" aria-label="Tahapan pemesanan">
                <div class="step-indicator completed">
                    <span class="step-dot"><i class="bi bi-check-lg"></i></span>
                    <span>Isi Form</span>
                </div>
                <span class="step-line completed"></span>
                <div class="step-indicator active">
                    <span class="step-dot">2</span>
                    <span>Konfirmasi</span>
                </div>
                <span class="step-line"></span>
                <div class="step-indicator">
                    <span class="step-dot">3</span>
                    <span>Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-start">

        {{-- Kolom Kiri: Rincian Data Reservasi --}}
        <div class="col-lg-7 col-xl-8">
            <div class="booking-card p-4 p-md-5">

                {{-- Notice Pemeriksaan --}}
                <div class="confirm-notice mb-4">
                    <i class="bi bi-shield-check confirm-notice-icon"></i>
                    <div>
                        <strong>Pastikan data sudah benar.</strong> Setelah menekan tombol konfirmasi, reservasi akan langsung dicatat ke sistem dan kode booking ditampilkan di layar.
                    </div>
                </div>

                {{-- Seksi 1: Data Penyewa --}}
                <div class="mb-4">
                    <div class="form-section-label mb-3">
                        <i class="bi bi-person me-1"></i> Data Penyewa
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-tile">
                                <div class="info-tile-label">Nama Lengkap</div>
                                <div class="info-tile-value">{{ $nama_pelanggan }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-tile">
                                <div class="info-tile-label">Nomor HP / WhatsApp</div>
                                <div class="info-tile-value">{{ $no_hp }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="booking-divider my-4">

                {{-- Seksi 2: Studio & Jadwal Sesi --}}
                <div class="mb-4">
                    <div class="form-section-label mb-3">
                        <i class="bi bi-calendar-event me-1"></i> Studio &amp; Jadwal Sesi
                    </div>

                    <div class="studio-highlight-box mb-3">
                        <div class="summary-icon-box">
                            <i class="bi bi-soundwave"></i>
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge rounded-pill studio-badge-code px-2 py-1">{{ $studio->id_studio }}</span>
                                <span class="badge bg-white text-secondary border rounded-pill px-2 py-1 small fw-semibold">
                                    {{ $studio->tipe_ruangan }}
                                </span>
                            </div>
                            <div class="fw-bold text-dark fs-6">{{ $studio->nama_studio }}</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="info-tile">
                                <div class="info-tile-label">Tanggal Sesi</div>
                                <div class="info-tile-value">{{ $tglFormat }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-tile">
                                <div class="info-tile-label">Waktu</div>
                                <div class="info-tile-value">{{ $rentangJam }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-tile">
                                <div class="info-tile-label">Durasi</div>
                                <div class="info-tile-value">{{ $durasi }} Jam</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Final Simpan Reservasi --}}
                <form action="{{ route('booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="nama_pelanggan" value="{{ $nama_pelanggan }}">
                    <input type="hidden" name="no_hp" value="{{ $no_hp }}">
                    <input type="hidden" name="studio_id" value="{{ $studio->id }}">
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                    <input type="hidden" name="jam_mulai" value="{{ $jamMulaiClean }}">
                    <input type="hidden" name="durasi" value="{{ $durasi }}">

                    <div class="d-flex flex-column-reverse flex-sm-row justify-content-sm-end align-items-stretch align-items-sm-center gap-2 pt-2">
                        <a href="{{ url('/booking?studio_id=' . $studio->id) }}" class="btn btn-booking-cancel text-center">
                            <i class="bi bi-pencil-square me-1"></i> Ubah Data
                        </a>
                        <button type="submit" class="btn btn-booking-submit">
                            <i class="bi bi-check-circle me-1"></i> Konfirmasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Biaya --}}
        <div class="col-lg-5 col-xl-4">
            <aside class="summary-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Rincian Biaya</h2>
                    <span class="badge rounded-pill summary-status-badge px-2 py-1">Siap Disimpan</span>
                </div>

                <div class="summary-studio-box d-flex align-items-center gap-3 mb-3">
                    <div class="summary-icon-box">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate">{{ $studio->nama_studio }}</div>
                        <div class="text-muted small text-truncate">{{ $studio->id_studio }} &bull; {{ $studio->tipe_ruangan }}</div>
                    </div>
                </div>

                <div class="summary-row">
                    <span class="summary-row-label">Tarif per Jam</span>
                    <span class="summary-row-value">Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Durasi Sewa</span>
                    <span class="summary-row-value">{{ $durasi }} Jam</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Jadwal</span>
                    <span class="summary-row-value">{{ $tglFormat }}</span>
                </div>

                <div class="summary-dashed"></div>

                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <span class="small fw-semibold text-secondary">Total Pembayaran</span>
                    <span class="summary-total-price">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</span>
                </div>

                <div class="summary-note-box">
                    <p class="summary-note mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Simpan kode booking yang muncul di layar setelah konfirmasi untuk ditunjukkan saat tiba di studio.
                    </p>
                </div>
            </aside>
        </div>

    </div>
</div>
@endsection