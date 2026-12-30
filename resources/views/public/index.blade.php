@extends('layout')
@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/beranda.css') }}" rel="stylesheet">
@endpush
@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@php
    // Hitung ringkasan statistik dan daftar tipe ruangan secara dinamis dari database
    $totalStudio    = $studios->count();
    $studioTersedia = $studios->where('tersedia', true)->count();
    $hargaTermurah  = $totalStudio > 0 ? $studios->min('harga_per_jam') : 0;
    $tipeRuangan    = $studios->pluck('tipe_ruangan')->filter()->unique()->values();
@endphp

<div class="studio-home pb-4">

    {{-- 1. HERO SECTION --}}
    <section class="studio-hero text-white shadow-lg">
        <div class="row align-items-center g-4 position-relative" style="z-index: 1;">
            <div class="col-lg-7">
                <span class="badge rounded-pill hero-badge px-3 py-2 mb-3">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                    Booking Sekarang
                </span>
                <h1 class="hero-title mb-3">
                    Pesan Ruang Kreatif & <span class="hero-gradient-text">Studio Musik</span> Terbaikmu
                </h1>
                <p class="text-white-50 fs-6 mb-4" style="max-width: 540px;">
                    Cek ketersediaan ruangan, pilih jadwal latihan atau rekaman favoritmu sekarang juga.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#daftar-studio" class="btn btn-studio-primary rounded-pill px-4 py-2">
                        <i class="bi bi-grid-fill me-1"></i> Lihat Daftar Studio
                    </a>
                    <a href="{{ url('/booking') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                        Langsung Booking <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            {{-- Kartu Visual Equalizer (muncul di layar desktop) --}}
            <div class="col-lg-5 d-none d-lg-block">
                <div class="soundwave-box text-center">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="small text-white-50 fw-semibold">
                            <i class="bi bi-broadcast text-info me-1"></i> Status Ruangan Live
                        </span>
                        <span class="badge rounded-pill bg-success bg-opacity-25 text-info border border-info border-opacity-25 px-2 py-1">
                            {{ $studioTersedia }} Siap Pakai
                        </span>
                    </div>
                    <div class="eq-bars mb-3">
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                        <div class="eq-bar"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. FLOATING STATS STRIP --}}
    <section class="stats-strip px-2 px-md-4 mb-5">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 d-flex align-items-center gap-3 h-100">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-music-player-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 lh-1 mb-1">{{ $totalStudio }}</div>
                        <div class="text-muted small">Total Studio</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 d-flex align-items-center gap-3 h-100">
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 lh-1 mb-1">{{ $studioTersedia }}</div>
                        <div class="text-muted small">Siap Booking</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 d-flex align-items-center gap-3 h-100">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6 lh-1 mb-1">Rp {{ number_format($hargaTermurah, 0, ',', '.') }}</div>
                        <div class="text-muted small">Mulai per Jam</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card p-3 d-flex align-items-center gap-3 h-100">
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-layers-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 lh-1 mb-1">{{ $tipeRuangan->count() }}</div>
                        <div class="text-muted small">Tipe Ruangan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. DAFTAR STUDIO + FILTER & PENCARIAN --}}
    <section id="daftar-studio" class="mb-5 pt-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="text-uppercase fw-bold small" style="color: #6366f1; letter-spacing: 0.08em;">
                    Pilihan Ruangan
                </span>
                <h2 class="fw-bold mb-1">Pilih Studio Sesuai Kebutuhanmu</h2>
                <p class="text-muted mb-0 small">Filter berdasarkan ketersediaan, tipe ruangan, atau cari nama studio.</p>
            </div>

            {{-- Kotak Pencarian --}}
            <div class="position-relative" style="min-width: 240px;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="searchStudio" class="form-control studio-search" placeholder="Cari nama atau kode studio...">
            </div>
        </div>

        {{-- Tombol Filter Kategori --}}
        @if($totalStudio > 0)
        <div class="d-flex flex-wrap gap-2 mb-4" id="filterPills">
            <button type="button" class="filter-pill active" data-filter="all">
                Semua ({{ $totalStudio }})
            </button>
            <button type="button" class="filter-pill" data-filter="status:tersedia">
                <i class="bi bi-check-circle text-success me-1"></i> Tersedia ({{ $studioTersedia }})
            </button>
            @foreach($tipeRuangan as $tipe)
                <button type="button" class="filter-pill" data-filter="tipe:{{ \Illuminate\Support\Str::slug($tipe) }}">
                    {{ $tipe }}
                </button>
            @endforeach
        </div>
        @endif

        {{-- Grid Kartu Studio --}}
        <div class="row g-4" id="studioGrid">
            @forelse($studios as $studio)
                @php
                    // Tentukan tema warna dan ikon header berdasarkan tipe ruangan
                    $tipeLower = strtolower($studio->tipe_ruangan);
                    if (str_contains($tipeLower, 'record') || str_contains($tipeLower, 'rekam')) {
                        $bannerBg   = 'linear-gradient(135deg, #4338ca 0%, #7c3aed 100%)';
                        $bannerIcon = 'bi-mic-fill';
                    } elseif (str_contains($tipeLower, 'podcast') || str_contains($tipeLower, 'voice')) {
                        $bannerBg   = 'linear-gradient(135deg, #0284c7 0%, #0d9488 100%)';
                        $bannerIcon = 'bi-headphones';
                    } elseif (str_contains($tipeLower, 'vip') || str_contains($tipeLower, 'deluxe') || str_contains($tipeLower, 'pro')) {
                        $bannerBg   = 'linear-gradient(135deg, #1e293b 0%, #b45309 100%)';
                        $bannerIcon = 'bi-vinyl-fill';
                    } elseif (str_contains($tipeLower, 'akustik') || str_contains($tipeLower, 'acoustic')) {
                        $bannerBg   = 'linear-gradient(135deg, #065f46 0%, #059669 100%)';
                        $bannerIcon = 'bi-music-note-beamed';
                    } else {
                        $bannerBg   = 'linear-gradient(135deg, #0f172a 0%, #334155 100%)';
                        $bannerIcon = 'bi-soundwave';
                    }
                @endphp

                <div class="col-12 col-md-6 col-lg-4 studio-item"
                     data-status="{{ $studio->tersedia ? 'tersedia' : 'terpakai' }}"
                     data-tipe="{{ \Illuminate\Support\Str::slug($studio->tipe_ruangan) }}"
                     data-nama="{{ strtolower($studio->nama_studio . ' ' . $studio->id_studio . ' ' . $studio->tipe_ruangan) }}">
                    <div class="card studio-card h-100 border-0 shadow-sm">

                        {{-- Visual Banner --}}
                        <div class="studio-card-banner" style="background: {{ $bannerBg }};">
                            <span class="badge rounded-pill code-badge position-absolute top-0 start-0 m-3 px-2 py-1">
                                {{ $studio->id_studio }}
                            </span>

                            @if($studio->tersedia)
                                <span class="badge rounded-pill status-badge-live position-absolute top-0 end-0 m-3 px-3 py-1 d-flex align-items-center gap-1">
                                    <span class="pulse-dot"></span> Tersedia
                                </span>
                            @else
                                <span class="badge rounded-pill status-badge-busy position-absolute top-0 end-0 m-3 px-3 py-1">
                                    <i class="bi bi-lock-fill me-1"></i> Sedang Dipakai
                                </span>
                            @endif

                            <i class="bi {{ $bannerIcon }} banner-icon"></i>
                        </div>

                        {{-- Info Studio --}}
                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small fw-semibold">
                                    {{ $studio->tipe_ruangan }}
                                </span>
                            </div>

                            <h5 class="fw-bold text-dark mb-3">{{ $studio->nama_studio }}</h5>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <div class="text-muted" style="font-size: 0.72rem; font-weight: 600;">TARIF SEWA</div>
                                    <div class="studio-price">
                                        Rp {{ number_format($studio->harga_per_jam, 0, ',', '.') }}
                                        <span class="text-muted fw-normal fs-6">/ jam</span>
                                    </div>
                                </div>
                            </div>

                            @if($studio->tersedia)
                                <a href="{{ url('/booking?studio_id=' . $studio->id) }}" class="btn btn-studio-primary w-100 rounded-pill py-2">
                                    <i class="bi bi-calendar-check me-1"></i> Booking Studio Ini
                                </a>
                            @else
                                <button type="button" class="btn btn-light text-muted border w-100 rounded-pill py-2" disabled>
                                    <i class="bi bi-x-circle me-1"></i> Belum Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 px-3 bg-white rounded-4 border">
                        <i class="bi bi-music-note-list text-muted" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mt-3 mb-1">Belum Ada Studio Terdaftar</h5>
                        <p class="text-muted small mb-0">Admin belum menambahkan data studio musik ke dalam sistem.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- State Kosong Saat Filter Tidak Menemukan Hasil --}}
        <div id="emptyFilterState" class="text-center py-5 px-3 bg-white rounded-4 border mt-3 d-none">
            <i class="bi bi-search text-muted" style="font-size: 2.5rem;"></i>
            <h6 class="fw-bold mt-3 mb-1">Studio Tidak Ditemukan</h6>
            <p class="text-muted small mb-3">Coba ubah kata kunci pencarian atau pilih filter lain.</p>
            <button type="button" id="resetFilterBtn" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                Tampilkan Semua Studio
            </button>
        </div>
    </section>

    {{-- 4. ALUR PEMESANAN --}}
    <section class="mb-5">
        <div class="text-center mb-4">
            <span class="text-uppercase fw-bold small" style="color: #6366f1; letter-spacing: 0.08em;">
                Cara Reservasi
            </span>
            <h2 class="fw-bold mb-1">4 Langkah Mudah Mulai Sesi</h2>
            <p class="text-muted small mb-0">Tanpa registrasi akun, proses reservasi cepat dan transparan.</p>
        </div>

        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-num mb-3">1</div>
                    <h6 class="fw-bold mb-1">Pilih Studio</h6>
                    <p class="text-muted small mb-0">Cari studio berstatus <strong>Tersedia</strong> sesuai tipe ruangan dan budget.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-num mb-3">2</div>
                    <h6 class="fw-bold mb-1">Isi Form Booking</h6>
                    <p class="text-muted small mb-0">Masukkan nama, nomor HP, tanggal, jam mulai, dan durasi sewa.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-num mb-3">3</div>
                    <h6 class="fw-bold mb-1">Cek Konfirmasi</h6>
                    <p class="text-muted small mb-0">Periksa kembali rincian jadwal dan total biaya sebelum disimpan.</p>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="step-card">
                    <div class="step-num mb-3">4</div>
                    <h6 class="fw-bold mb-1">Reservasi Tercatat</h6>
                    <p class="text-muted small mb-0">Simpan kode booking yang muncul di layar untuk ditunjukkan saat tiba di studio.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. BOTTOM CTA --}}
    <section class="bottom-cta text-white p-4 p-md-5 shadow-sm">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h4 class="fw-bold mb-1">Siap Latihan atau Rekaman Hari Ini?</h4>
                <p class="text-white-50 mb-0 small">Amankan jadwal favoritmu sekarang sebelum ruangan dipesan pelanggan lain.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ url('/booking') }}" class="btn btn-light fw-bold rounded-pill px-4 py-2 text-dark">
                    <i class="bi bi-calendar-plus me-1"></i> Mulai Reservasi
                </a>
            </div>
        </div>
    </section>

</div>

{{-- Script Filter & Live Search Sisi Klien --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pills       = document.querySelectorAll('#filterPills .filter-pill');
        const searchInput = document.getElementById('searchStudio');
        const items       = document.querySelectorAll('#studioGrid .studio-item');
        const emptyState  = document.getElementById('emptyFilterState');
        const resetBtn    = document.getElementById('resetFilterBtn');

        if (items.length === 0) return;

        let activeFilter = 'all';

        function applyFilters() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            items.forEach(function (item) {
                const status = item.dataset.status;
                const tipe   = item.dataset.tipe;
                const nama   = item.dataset.nama;

                let matchPill = true;
                if (activeFilter.startsWith('status:')) {
                    matchPill = (status === activeFilter.replace('status:', ''));
                } else if (activeFilter.startsWith('tipe:')) {
                    matchPill = (tipe === activeFilter.replace('tipe:', ''));
                }

                const matchSearch = keyword === '' || nama.includes(keyword);
                const show = matchPill && matchSearch;

                item.classList.toggle('d-none', !show);
                if (show) visibleCount++;
            });

            if (emptyState) {
                emptyState.classList.toggle('d-none', visibleCount > 0);
            }
        }

        pills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                pills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                activeFilter = pill.dataset.filter;
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                activeFilter = 'all';
                if (searchInput) searchInput.value = '';
                pills.forEach(p => p.classList.toggle('active', p.dataset.filter === 'all'));
                applyFilters();
            });
        }
    });
</script>
@endsection