@extends('layout')

@section('title', 'Edit Studio - Admin StudioMusik')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@php
    $daftarTipe = ['Reguler', 'VIP', 'Recording'];
    $tipeAktif  = old('tipe_ruangan', $studio->tipe_ruangan);
    if ($tipeAktif && !in_array($tipeAktif, $daftarTipe)) {
        $daftarTipe[] = $tipeAktif;
    }
@endphp

@section('content')
<div class="admin-form-wrap">
    <div class="mb-3">
        <a href="{{ route('studios.index') }}" class="admin-back-link mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Studio
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h4 class="fw-bold mb-0">Edit Studio</h4>
            <span class="badge bg-light text-dark border fw-medium">{{ $studio->id_studio }}</span>
        </div>
    </div>

    <div class="admin-form-card">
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

        <form action="{{ route('studios.update', $studio->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-5">
                    <label for="id_studio" class="admin-label">Kode Studio</label>
                    <input type="text"
                           id="id_studio"
                           name="id_studio"
                           class="form-control admin-input @error('id_studio') is-invalid @enderror"
                           value="{{ old('id_studio', $studio->id_studio) }}"
                           required>
                    @error('id_studio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-7">
                    <label for="nama_studio" class="admin-label">Nama Studio</label>
                    <input type="text"
                           id="nama_studio"
                           name="nama_studio"
                           class="form-control admin-input @error('nama_studio') is-invalid @enderror"
                           value="{{ old('nama_studio', $studio->nama_studio) }}"
                           required>
                    @error('nama_studio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <div class="col-md-6">
                        <label for="tipe_ruangan" class="admin-label">Tipe Ruangan</label>
                        <input type="text"
                               id="tipe_ruangan"
                               name="tipe_ruangan"
                               class="form-control admin-input @error('tipe_ruangan') is-invalid @enderror"
                               value="{{ old('tipe_ruangan', $studio->tipe_ruangan) }}"
                               placeholder=""
                               required>
                        @error('tipe_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="tersedia" class="admin-label">Status Ketersediaan</label>
                    <select id="tersedia"
                            name="tersedia"
                            class="form-select admin-input @error('tersedia') is-invalid @enderror"
                            required>
                        <option value="1" {{ old('tersedia', $studio->tersedia ? '1' : '0') == '1' ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('tersedia', $studio->tersedia ? '1' : '0') == '0' ? 'selected' : '' }}>Dipakai</option>
                    </select>
                    @error('tersedia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="harga_per_jam" class="admin-label">Harga Sewa / Jam</label>
                    <div class="input-group">
                        <span class="input-group-text admin-input-prefix">Rp</span>
                        <input type="number"
                               id="harga_per_jam"
                               name="harga_per_jam"
                               class="form-control admin-input admin-input-with-prefix @error('harga_per_jam') is-invalid @enderror"
                               value="{{ old('harga_per_jam', $studio->harga_per_jam) }}"
                               min="0"
                               step="1000"
                               required>
                    </div>
                    @error('harga_per_jam')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="admin-divider my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('studios.index') }}" class="btn btn-light border px-4 fw-semibold">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection