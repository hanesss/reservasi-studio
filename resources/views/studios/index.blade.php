@extends('layout')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Kelola Data Studio</h4>
        <small class="text-muted">
            Total: <strong>{{ $studios->count() }}</strong> studio &bull;
            <span class="text-success">{{ $studios->where('tersedia', true)->count() }} tersedia</span> &bull;
            <span class="text-danger">{{ $studios->where('tersedia', false)->count() }} dipakai</span>
        </small>
    </div>
    <a href="{{ route('studios.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Studio
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white datatable">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Nama Studio</th>
                    <th>Tipe Ruangan</th>
                    <th>Harga / Jam</th>
                    <th>Status</th>
                    <th class="text-center pe-4 col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($studios as $s)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-dark border fw-medium">{{ $s->id_studio }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $s->nama_studio }}</td>
                        <td class="text-muted">{{ $s->tipe_ruangan }}</td>
                        <td class="fw-semibold text-primary">
                            Rp{{ number_format($s->harga_per_jam, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($s->tersedia)
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-medium">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-medium">
                                    Dipakai
                                </span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="admin-action-group">
                                <a href="{{ route('studios.edit', $s->id) }}"
                                   class="btn-icon-action btn-icon-edit"
                                   title="Edit Studio"
                                   aria-label="Edit {{ $s->nama_studio }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('studios.destroy', $s->id) }}"
                                      method="POST"
                                      class="form-delete m-0"
                                      data-nama="{{ $s->nama_studio }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-icon-action btn-icon-delete"
                                            title="Hapus Studio"
                                            aria-label="Hapus {{ $s->nama_studio }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data studio. Klik <strong>+ Tambah Studio</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection