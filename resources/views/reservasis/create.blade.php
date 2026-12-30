@extends('layout')

@section('title', 'Tambah Reservasi - Admin StudioMusik')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="admin-form-wrap">
    <div class="mb-3">
        <a href="{{ route('reservasis.index') }}" class="admin-back-link mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Reservasi
        </a>
        <h4 class="fw-bold mb-0">Tambah Reservasi Baru</h4>
        <small class="text-muted">Masukkan identitas pelanggan, pilih studio, dan tentukan jadwal sesi. Total akhir dihitung otomatis oleh sistem.</small>
    </div>

    <div class="admin-form-card">
        @if (session('error'))
            <div class="admin-flash-error d-flex align-items-center gap-2 p-3 mb-4">
                <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-flash-error d-flex align-items-start gap-2 p-3 mb-4">
                <i class="bi bi-exclamation-circle-fill mt-1 flex-shrink-0"></i>
                <div>
                    <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('reservasis.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="nama_pelanggan" class="admin-label">Nama Pelanggan</label>
                    <input type="text"
                           id="nama_pelanggan"
                           name="nama_pelanggan"
                           class="form-control admin-input @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan') }}"
                           placeholder=""
                           required>
                    @error('nama_pelanggan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="no_hp" class="admin-label">Nomor HP / WhatsApp</label>
                    <input type="tel"
                           id="no_hp"
                           name="no_hp"
                           class="form-control admin-input @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp') }}"
                           placeholder=""
                           required>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="studio_id" class="admin-label">Pilih Studio</label>
                    <select id="studio_id"
                            name="studio_id"
                            class="form-select admin-input @error('studio_id') is-invalid @enderror"
                            required>
                        <option value="" data-harga="0" disabled {{ old('studio_id') ? '' : 'selected' }}>-- Pilih ruangan studio --</option>
                        @foreach ($studios as $s)
                            <option value="{{ $s->id }}"
                                    data-harga="{{ $s->harga_per_jam }}"
                                    {{ old('studio_id') == $s->id ? 'selected' : '' }}
                                    {{ $s->tersedia ? '' : 'disabled' }}>
                                {{ $s->id_studio }} — {{ $s->nama_studio }} ({{ $s->tipe_ruangan }}) • Rp{{ number_format($s->harga_per_jam, 0, ',', '.') }}/jam{{ $s->tersedia ? '' : ' [Dipakai]' }}
                            </option>
                        @endforeach
                    </select>
                    @error('studio_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="tanggal" class="admin-label">Tanggal Sesi</label>
                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           class="form-control admin-input @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="jam_mulai" class="admin-label">Jam Mulai</label>
                    <input type="time"
                           id="jam_mulai"
                           name="jam_mulai"
                           class="form-control admin-input @error('jam_mulai') is-invalid @enderror"
                           value="{{ old('jam_mulai') }}"
                           required>
                    @error('jam_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="durasi" class="admin-label">Durasi (Jam)</label>
                    <input type="number"
                           id="durasi"
                           name="durasi"
                           class="form-control admin-input @error('durasi') is-invalid @enderror"
                           value="{{ old('durasi', 1) }}"
                           min="1"
                           max="12"
                           required>
                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="admin-estimate-box d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div>
                            <div class="admin-estimate-label">Estimasi Total Biaya</div>
                            <div id="estimasiDetail" class="small text-muted">Pilih studio dan durasi untuk melihat estimasi.</div>
                        </div>
                        <div id="estimasiTotal" class="admin-estimate-value">Rp0</div>
                    </div>
                </div>
            </div>

            <hr class="admin-divider my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('reservasis.index') }}" class="btn btn-light border px-4 fw-semibold">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                    <i class="bi bi-check-lg me-1"></i> Simpan Reservasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush