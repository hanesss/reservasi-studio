@extends('layout')

@push('styles')
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Kelola Data Reservasi</h4>
        <small class="text-muted">
            Total: <strong>{{ $reservasis->count() }}</strong> transaksi &bull;
            <span class="text-warning-emphasis">{{ $reservasis->where('status_reservasi', 'Booking')->count() }} aktif</span> &bull;
            <span class="text-success">{{ $reservasis->where('status_reservasi', 'Selesai')->count() }} selesai</span>
        </small>
    </div>
    <a href="{{ route('reservasis.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Reservasi
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white datatable">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Studio</th>
                    <th>Pelanggan</th>
                    <th>Jadwal</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th class="text-center pe-4 col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reservasis as $r)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-dark border fw-medium">{{ $r->id_reservasi }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $r->studio?->nama_studio ?? '-' }}</div>
                            <small class="text-muted">{{ $r->studio?->tipe_ruangan ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $r->pelanggan?->nama_pelanggan ?? '-' }}</div>
                            <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $r->pelanggan?->no_hp ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="text-dark">{{ $r->tanggal }}</div>
                            <small class="text-muted">{{ substr((string) $r->jam_mulai, 0, 5) }} ({{ $r->durasi }} jam)</small>
                        </td>
                        <td class="fw-semibold text-primary">
                            Rp{{ number_format($r->total_biaya, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($r->status_reservasi === 'Booking')
                                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-1 fw-medium">
                                    Booking
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-medium">
                                    {{ $r->status_reservasi }}
                                </span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="admin-action-group">
                                {{-- Tombol Cetak PDF --}}
                                <a href="{{ route('booking.cetak', $r->id) }}"
                                   class="btn-icon-action btn-icon-pdf"
                                   title="Cetak PDF"
                                   aria-label="Cetak PDF {{ $r->id_reservasi }}">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>

                                {{-- Tombol Tandai Selesai (muncul selama status Booking) --}}
                                @if ($r->status_reservasi === 'Booking')
                                    <form action="{{ route('reservasis.selesai', $r->id) }}"
                                          method="POST"
                                          class="form-selesai m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="btn-icon-action btn-icon-success"
                                                title="Tandai Selesai"
                                                aria-label="Selesaikan {{ $r->id_reservasi }}">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                @endif

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('reservasis.destroy', $r->id) }}"
                                      method="POST"
                                      class="form-delete m-0"
                                      data-nama="{{ $r->id_reservasi }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-icon-action btn-icon-delete"
                                            title="Hapus Reservasi"
                                            aria-label="Hapus {{ $r->id_reservasi }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                            Belum ada data reservasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection