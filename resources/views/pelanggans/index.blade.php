@extends('layout')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Kelola Data Pelanggan</h4>
        <small class="text-muted">
            Total: <strong>{{ $pelanggans->count() }}</strong> pelanggan terdaftar
        </small>
    </div>
    <a href="{{ route('pelanggans.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white datatable">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP</th>
                    <th class="text-center pe-4 col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggans as $p)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-dark border fw-medium">
                                {{ $p->id_pelanggan ?? 'PLG-' . str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $p->nama_pelanggan }}</td>
                        <td class="text-muted">
                            <i class="bi bi-telephone me-1 small"></i>{{ $p->no_hp }}
                        </td>
                        <td class="text-center pe-4">
                            <div class="admin-action-group">
                                <a href="{{ route('pelanggans.edit', $p->id) }}"
                                   class="btn-icon-action btn-icon-edit"
                                   title="Edit Pelanggan"
                                   aria-label="Edit {{ $p->nama_pelanggan }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('pelanggans.destroy', $p->id) }}"
                                      method="POST"
                                      class="form-delete m-0"
                                      data-nama="{{ $p->nama_pelanggan }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-icon-action btn-icon-delete"
                                            title="Hapus Pelanggan"
                                            aria-label="Hapus {{ $p->nama_pelanggan }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data pelanggan. Klik <strong>+ Tambah Pelanggan</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection