/*
 * Script     : public/js/booking.js
 * Deskripsi  : Kalkulasi estimasi biaya & ringkasan jadwal real-time pada form booking.
 * Author     : Hanif Isma Nugraha
 * Version    : 1.0
 * Updated    : 2026-12-30
 */

document.addEventListener('DOMContentLoaded', function () {
    const studioSelect  = document.getElementById('studio_id');
    const tanggalInput  = document.getElementById('tanggal');
    const jamInput      = document.getElementById('jam_mulai');
    const durasiInput   = document.getElementById('durasi');

    const sumNama       = document.getElementById('summaryNama');
    const sumMeta       = document.getElementById('summaryMeta');
    const sumTanggal    = document.getElementById('summaryTanggal');
    const sumJam        = document.getElementById('summaryJam');
    const sumDurasi     = document.getElementById('summaryDurasi');
    const sumTarif      = document.getElementById('summaryTarif');
    const sumTotal      = document.getElementById('summaryTotal');

    if (!studioSelect) return;

    function formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
    }

    function formatTanggal(value) {
        if (!value) return '-';
        const parts = value.split('-');
        if (parts.length !== 3) return value;

        const dateObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
        return dateObj.toLocaleDateString('id-ID', {
            weekday: 'short',
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    function formatRentangJam(jamMulai, durasi) {
        if (!jamMulai) return '-';
        const [hour, minute] = jamMulai.split(':').map(Number);
        if (Number.isNaN(hour) || Number.isNaN(minute)) return jamMulai;

        if (!durasi || durasi < 1) {
            return jamMulai + ' WIB';
        }

        const totalHour = hour + durasi;
        const endHour = String(totalHour % 24).padStart(2, '0');
        const endMinute = String(minute).padStart(2, '0');
        const nextDay = totalHour >= 24 ? ' (+1)' : '';

        return `${jamMulai} – ${endHour}:${endMinute} WIB${nextDay}`;
    }

    function updateSummary() {
        const selected = studioSelect.options[studioSelect.selectedIndex];
        const hasStudio = selected && selected.value !== '';
        const harga = hasStudio ? Number(selected.dataset.harga || 0) : 0;
        const durasi = Math.max(0, parseInt(durasiInput.value, 10) || 0);

        if (hasStudio) {
            sumNama.textContent = selected.dataset.nama || '-';
            sumMeta.textContent = `${selected.dataset.kode} • ${selected.dataset.tipe}`;
            sumTarif.textContent = formatRupiah(harga) + ' / jam';
        } else {
            sumNama.textContent = 'Belum memilih studio';
            sumMeta.textContent = 'Pilih ruangan di formulir';
            sumTarif.textContent = '-';
        }

        sumTanggal.textContent = formatTanggal(tanggalInput.value);
        sumJam.textContent = formatRentangJam(jamInput.value, durasi);
        sumDurasi.textContent = durasi > 0 ? `${durasi} Jam` : '-';

        const total = harga * durasi;
        sumTotal.textContent = total > 0 ? formatRupiah(total) : 'Rp 0';
    }

    [studioSelect, tanggalInput, jamInput, durasiInput].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', updateSummary);
        el.addEventListener('input', updateSummary);
    });

    updateSummary();
});