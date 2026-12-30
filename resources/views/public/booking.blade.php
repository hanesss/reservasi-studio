@extends('layout')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/booking.css') }}" rel="stylesheet">
@endpush

@php
    $activeStudioId = old('studio_id', $selectedStudioId ?? request('studio_id'));
@endphp

@section('content')
<div class="booking-page py-2 pb-5">

    {{-- Header & Stepper --}}
    <div class="mb-4">
        <a href="{{ url('/') }}" class="booking-back-link mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <h1 class="booking-title h2 mb-1">Reservasi Studio Musik</h1>
                <p class="text-muted small mb-0">Lengkapi data di bawah untuk lanjut ke tahap pengecekan jadwal dan biaya.</p>
            </div>

            <div class="booking-stepper" aria-label="Tahapan pemesanan">
                <div class="step-indicator active">
                    <span class="step-dot">1</span>
                    <span>Isi Form</span>
                </div>
                <span class="step-line"></span>
                <div class="step-indicator">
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

        {{-- Kolom Kiri: Formulir --}}
        <div class="col-lg-7 col-xl-8">
            <div class="booking-card p-4 p-md-5">
                <form action="{{ url('/booking/konfirmasi') }}" method="POST">
                    @csrf

                    {{-- Seksi 1: Data Penyewa --}}
                    <div class="mb-4">
                        <div class="form-section-label mb-3">
                            <i class="bi bi-person me-1"></i> Data Penyewa
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_pelanggan" class="booking-label">Nama Lengkap</label>
                                <input type="text"
                                       id="nama_pelanggan"
                                       name="nama_pelanggan"
                                       class="form-control booking-input @error('nama_pelanggan') is-invalid @enderror"
                                       value="{{ old('nama_pelanggan') }}"
                                       placeholder="Nama Lengkap"
                                       autocomplete="name"
                                       required>
                                @error('nama_pelanggan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="no_hp" class="booking-label">Nomor HP / WhatsApp</label>
                                <input type="tel"
                                       id="no_hp"
                                       name="no_hp"
                                       class="form-control booking-input @error('no_hp') is-invalid @enderror"
                                       value="{{ old('no_hp') }}"
                                       placeholder="08xxxxxxxxxx"
                                       autocomplete="tel"
                                       inputmode="tel"
                                       required>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="booking-divider my-4">

                    {{-- Seksi 2: Pilihan Studio & Jadwal --}}
                    <div class="mb-4">
                        <div class="form-section-label mb-3">
                            <i class="bi bi-calendar-event me-1"></i> Studio &amp; Jadwal Sesi
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="studio_id" class="booking-label">Pilih Studio Musik</label>
                                <select id="studio_id"
                                        name="studio_id"
                                        class="form-select booking-input @error('studio_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih ruangan yang tersedia --</option>
                                    @forelse($studios as $studio)
                                        <option value="{{ $studio->id }}"
                                                data-nama="{{ $studio->nama_studio }}"
                                                data-kode="{{ $studio->id_studio }}"
                                                data-tipe="{{ $studio->tipe_ruangan }}"
                                                data-harga="{{ $studio->harga_per_jam }}"
                                                @selected($studio->tersedia && (string) $activeStudioId === (string) $studio->id)
                                                @disabled(!$studio->tersedia)>
                                            {{ $studio->nama_studio }} ({{ $studio->tipe_ruangan }}) — Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}/jam{{ !$studio->tersedia ? ' [Sedang Dipakai]' : '' }}
                                        </option>
                                    @empty
                                        <option value="" disabled>Belum ada studio terdaftar</option>
                                    @endforelse
                                </select>
                                @error('studio_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-5">
                                <label for="tanggal" class="booking-label">Tanggal Booking</label>
                                <input type="date"
                                       id="tanggal"
                                       name="tanggal"
                                       class="form-control booking-input @error('tanggal') is-invalid @enderror"
                                       value="{{ old('tanggal', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="jam_mulai" class="booking-label">Jam Mulai</label>
                                <input type="time"
                                       id="jam_mulai"
                                       name="jam_mulai"
                                       class="form-control booking-input @error('jam_mulai') is-invalid @enderror"
                                       value="{{ old('jam_mulai', '14:00') }}"
                                       required>
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="durasi" class="booking-label">Durasi</label>
                                <div class="input-group booking-input-group">
                                    <input type="number"
                                           id="durasi"
                                           name="durasi"
                                           class="form-control booking-input @error('durasi') is-invalid @enderror"
                                           value="{{ old('durasi', 1) }}"
                                           min="1"
                                           max="12"
                                           required>
                                    <span class="input-group-text">Jam</span>
                                </div>
                                @error('durasi')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex flex-column-reverse flex-sm-row justify-content-sm-end align-items-stretch align-items-sm-center gap-2 pt-2">
                        <a href="{{ url('/') }}" class="btn btn-booking-cancel text-center">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-booking-submit">
                            Lanjut<i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Estimasi --}}
        <div class="col-lg-5 col-xl-4">
            <aside class="summary-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold mb-0">Ringkasan Reservasi</h2>
                    <span class="badge bg-white text-secondary border rounded-pill px-2 py-1 small">Estimasi</span>
                </div>

                <div class="summary-studio-box d-flex align-items-center gap-3 mb-3">
                    <div class="summary-icon-box">
                        <i class="bi bi-soundwave"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold text-dark text-truncate" id="summaryNama">Belum memilih studio</div>
                        <div class="text-muted small text-truncate" id="summaryMeta">Pilih ruangan di formulir</div>
                    </div>
                </div>

                <div class="summary-row">
                    <span class="summary-row-label">Tanggal</span>
                    <span class="summary-row-value" id="summaryTanggal">-</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Waktu Sesi</span>
                    <span class="summary-row-value" id="summaryJam">-</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Durasi</span>
                    <span class="summary-row-value" id="summaryDurasi">-</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Tarif</span>
                    <span class="summary-row-value" id="summaryTarif">-</span>
                </div>

                <div class="summary-dashed"></div>

                <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <span class="small fw-semibold text-secondary">Estimasi Total</span>
                    <span class="summary-total-price" id="summaryTotal">Rp 0</span>
                </div>

                <p class="summary-note mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Data belum disimpan di tahap ini. Kamu masih bisa memeriksa ulang seluruh rincian di halaman konfirmasi.
                </p>
            </aside>
        </div>

    </div>
</div>

<script src="{{ asset('js/booking.js') }}"></script>
@endsection