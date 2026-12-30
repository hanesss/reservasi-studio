@extends('layout')

@section('title', 'Edit Pelanggan - Admin StudioMusik')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="admin-form-wrap">
    <div class="mb-3">
        <a href="{{ route('pelanggans.index') }}" class="admin-back-link mb-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Data Pelanggan
        </a>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <h4 class="fw-bold mb-0">Edit Pelanggan</h4>
            <span class="badge bg-light text-dark border fw-medium">
                {{ $pelanggan->id_pelanggan ?? 'PLG-' . str_pad($pelanggan->id, 3, '0', STR_PAD_LEFT) }}
            </span>
        </div>
    </div>

    <div class="admin-form-card">
        <form action="{{ route('pelanggans.update', $pelanggan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-7">
                    <label for="nama_pelanggan" class="admin-label">Nama Lengkap</label>
                    <input type="text"
                           id="nama_pelanggan"
                           name="nama_pelanggan"
                           class="form-control admin-input @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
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
                           value="{{ old('no_hp', $pelanggan->no_hp) }}"
                           required>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <hr class="admin-divider my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('pelanggans.index') }}" class="btn btn-light border px-4 fw-semibold">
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