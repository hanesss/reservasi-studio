
@php
    // Pemetaan fleksibel agar aman dengan variasi nama kolom/relasi model
    $kodeBooking   = $reservasi->id_reservasi ?? $reservasi->kode_booking ?? ('RSV-' . $reservasi->id);
    $namaPelanggan = $reservasi->pelanggan?->nama_pelanggan ?? $reservasi->pelanggan?->nama ?? $reservasi->nama_pelanggan ?? '-';
    $noHp          = $reservasi->pelanggan?->no_hp ?? $reservasi->no_hp ?? '-';
    $studioData    = $reservasi->studio ?? $studio ?? null;

    $jamMulaiClean = substr((string) $reservasi->jam_mulai, 0, 5);
    $durasi        = (int) $reservasi->durasi;
    $totalRaw      = $reservasi->total_biaya ?? $reservasi->total_harga ?? 0;
    $tarifPerJam   = $studioData
        ? (int) $studioData->harga_per_jam
        : ($durasi > 0 ? (int) round($totalRaw / $durasi) : 0);
    $totalBiaya    = $totalRaw > 0 ? $totalRaw : ($tarifPerJam * $durasi);

    $tglFormat     = \Carbon\Carbon::parse($reservasi->tanggal)->locale('id')->translatedFormat('l, d F Y');
    $mulaiObj      = \Carbon\Carbon::createFromFormat('H:i', $jamMulaiClean);
    $selesaiObj    = $mulaiObj->copy()->addHours($durasi);
    $lintasHari    = $selesaiObj->format('Y-m-d') !== $mulaiObj->format('Y-m-d');
    $rentangJam    = $jamMulaiClean . ' - ' . $selesaiObj->format('H:i') . ' WIB' . ($lintasHari ? ' (+1)' : '');
    $statusTeks    = $reservasi->status ?? 'Tercatat';

    $tglCetak      = \Carbon\Carbon::now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') . ' WIB';
    $tglPesan      = $reservasi->created_at
        ? \Carbon\Carbon::parse($reservasi->created_at)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i') . ' WIB'
        : $tglCetak;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Reservasi - {{ $kodeBooking }}</title>
    <style>{!! file_exists(public_path('css/pdf.css')) ? file_get_contents(public_path('css/pdf.css')) : '' !!}</style>
</head>
<body>
    <div class="pdf-wrapper">

        {{-- 1. HEADER BANNER --}}
        <div class="pdf-header">
            <table class="pdf-header-table">
                <tr>
                    <td class="pdf-header-left">
                        <p class="pdf-brand">Studio<span class="pdf-brand-accent">Musik</span></p>
                        <p class="pdf-brand-sub">Sistem Reservasi Studio Musik</p>
                    </td>
                    <td class="pdf-header-right">
                        <p class="pdf-doc-title">Bukti Reservasi</p>
                        <p class="pdf-doc-sub">Dokumen Resmi Pemesanan</p>
                    </td>
                </tr>
            </table>
        </div>

        {{-- 2. ISI DOKUMEN --}}
        <div class="pdf-body">

            {{-- Strip Kode Booking, Waktu Pemesanan & Status --}}
            <table class="pdf-meta-box">
                <tr>
                    <td class="pdf-meta-cell pdf-meta-kode">
                        <div class="pdf-meta-label">Kode Booking</div>
                        <div class="pdf-kode-value">{{ $kodeBooking }}</div>
                    </td>
                    <td class="pdf-meta-cell pdf-meta-tgl">
                        <div class="pdf-meta-label">Waktu Pemesanan</div>
                        <div class="pdf-meta-value">{{ $tglPesan }}</div>
                    </td>
                    <td class="pdf-meta-cell-last">
                        <div class="pdf-meta-label">Status</div>
                        <span class="pdf-status-badge">{{ $statusTeks }}</span>
                    </td>
                </tr>
            </table>

            {{-- Seksi Data Penyewa --}}
            <div class="pdf-section">
                <div class="pdf-section-title">Data Penyewa</div>
                <table class="pdf-info-table">
                    <tr>
                        <td class="pdf-info-cell pdf-info-cell-left">
                            <div class="pdf-tile">
                                <div class="pdf-tile-label">Nama Lengkap</div>
                                <div class="pdf-tile-value">{{ $namaPelanggan }}</div>
                            </div>
                        </td>
                        <td class="pdf-info-cell pdf-info-cell-right">
                            <div class="pdf-tile">
                                <div class="pdf-tile-label">Nomor HP / WhatsApp</div>
                                <div class="pdf-tile-value">{{ $noHp }}</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            {{-- Seksi Detail Studio & Jadwal --}}
            <div class="pdf-section">
                <div class="pdf-section-title">Studio &amp; Jadwal Sesi</div>

                @if($studioData)
                    <table class="pdf-studio-box">
                        <tr>
                            <td class="pdf-studio-cell">
                                <span class="pdf-studio-code">{{ $studioData->id_studio }}</span>
                                <span class="pdf-studio-type">{{ $studioData->tipe_ruangan }}</span>
                                <div class="pdf-studio-name">{{ $studioData->nama_studio }}</div>
                            </td>
                        </tr>
                    </table>
                @endif

                <table class="pdf-info-table">
                    <tr>
                        <td class="pdf-info-cell-3a">
                            <div class="pdf-tile">
                                <div class="pdf-tile-label">Tanggal Sesi</div>
                                <div class="pdf-tile-value">{{ $tglFormat }}</div>
                            </div>
                        </td>
                        <td class="pdf-info-cell-3b">
                            <div class="pdf-tile">
                                <div class="pdf-tile-label">Waktu</div>
                                <div class="pdf-tile-value">{{ $rentangJam }}</div>
                            </div>
                        </td>
                        <td class="pdf-info-cell-3c">
                            <div class="pdf-tile">
                                <div class="pdf-tile-label">Durasi</div>
                                <div class="pdf-tile-value">{{ $durasi }} Jam</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <hr class="pdf-dashed-divider">

            {{-- Seksi Rincian Biaya --}}
            <div class="pdf-section">
                <div class="pdf-section-title">Rincian Biaya</div>
                <table class="pdf-bill-table">
                    <thead>
                        <tr>
                            <th class="pdf-bill-col-desc">Deskripsi</th>
                            <th class="pdf-bill-col-rate pdf-text-right">Tarif / Jam</th>
                            <th class="pdf-bill-col-qty pdf-text-center">Durasi</th>
                            <th class="pdf-bill-col-total pdf-text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Sewa {{ $studioData ? $studioData->nama_studio : 'Studio Musik' }}</strong>
                                @if($studioData)
                                    <div class="pdf-bill-sub">{{ $studioData->id_studio }} &bull; {{ $studioData->tipe_ruangan }}</div>
                                @endif
                            </td>
                            <td class="pdf-text-right">Rp {{ number_format($tarifPerJam, 0, ',', '.') }}</td>
                            <td class="pdf-text-center">{{ $durasi }} Jam</td>
                            <td class="pdf-text-right"><strong>Rp {{ number_format($totalBiaya, 0, ',', '.') }}</strong></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="pdf-total-row">
                            <td colspan="3" class="pdf-total-label">Total Pembayaran</td>
                            <td class="pdf-total-amount">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Catatan Penting --}}
            <div class="pdf-note-box">
                <p class="pdf-note-title">Informasi &amp; Ketentuan</p>
                <ul class="pdf-note-list">
                    <li>Simpan dokumen PDF ini atau catat kode booking <strong>{{ $kodeBooking }}</strong> untuk ditunjukkan kepada petugas saat tiba di lokasi studio.</li>
                    <li>Rincian jadwal dan total biaya dihitung secara otomatis oleh sistem berdasarkan data reservasi yang tercatat.</li>
                    <li>Apabila terdapat perubahan jadwal atau pembatalan, silakan menghubungi admin studio.</li>
                </ul>
            </div>

        </div>

        {{-- 3. FOOTER --}}
        <div class="pdf-footer">
            <table class="pdf-footer-table">
                <tr>
                    <td class="pdf-footer-left">Dicetak pada: {{ $tglCetak }}</td>
                    <td class="pdf-footer-right">StudioMusik &mdash; Bukti Reservasi Sah</td>
                </tr>
            </table>
        </div>

    </div>
</body>
</html>