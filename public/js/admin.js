/*
 * Script     : public/js/admin.js
 * Deskripsi  : Utilitas interaksi area admin (toggle password, live search tabel,
 *              dan konfirmasi hapus SweetAlert2).
 * Author     : Hanif Isma Nugraha
 * Version    : 1.0
 * Updated    : 2026-12-30
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle tampilkan / sembunyikan password (halaman login)
    document.querySelectorAll('.btn-password-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.dataset.target;
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (icon) {
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            }
        });
    });

    // 2. Live search baris tabel admin
    const searchInput = document.getElementById('adminTableSearch');
    const tableBody   = document.querySelector('#adminTable tbody');
    const emptyRow    = document.getElementById('adminSearchEmpty');

    if (searchInput && tableBody) {
        const rows = Array.from(tableBody.querySelectorAll('tr[data-search]'));

        searchInput.addEventListener('input', function () {
            const keyword = searchInput.value.trim().toLowerCase();
            let visible = 0;

            rows.forEach(function (row) {
                const text = (row.dataset.search || '').toLowerCase();
                const show = keyword === '' || text.includes(keyword);
                row.classList.toggle('d-none', !show);
                if (show) visible++;
            });

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', visible > 0 || rows.length === 0);
            }
        });
    }

    // 3. Konfirmasi hapus data dengan SweetAlert2
    document.querySelectorAll('form.form-delete').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const label = form.dataset.nama || 'data ini';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus data?',
                    text: `Yakin ingin menghapus ${label}? Tindakan ini tidak bisa dibatalkan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else if (window.confirm(`Yakin ingin menghapus ${label}?`)) {
                form.submit();
            }
        });
    });
});

// Kalkulasi otomatis estimasi biaya di form Tambah Reservasi
const studioSelect   = document.getElementById('studio_id');
const durasiInput    = document.getElementById('durasi');
const estimasiTotal  = document.getElementById('estimasiTotal');
const estimasiDetail = document.getElementById('estimasiDetail');

if (studioSelect && durasiInput && estimasiTotal) {
    const updateEstimasi = function () {
        const selectedOption = studioSelect.options[studioSelect.selectedIndex];
        const harga  = parseInt(selectedOption?.dataset?.harga || '0', 10);
        const durasi = Math.max(0, parseInt(durasiInput.value || '0', 10));
        const total  = harga * durasi;

        estimasiTotal.textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(total);

        if (estimasiDetail) {
            estimasiDetail.textContent = harga > 0 && durasi > 0
                ? `Rp${new Intl.NumberFormat('id-ID').format(harga)} × ${durasi} jam`
                : 'Pilih studio dan durasi untuk melihat estimasi.';
        }
    };

    studioSelect.addEventListener('change', updateEstimasi);
    durasiInput.addEventListener('input', updateEstimasi);
    updateEstimasi();
}