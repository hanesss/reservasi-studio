/*
 * Script     : public/js/layout.js
 * Deskripsi  : Flash pop-up otomatis, konfirmasi SweetAlert2 (event delegation
 *              untuk DataTables), dan inisialisasi DataTables bahasa Indonesia.
 * Author     : Hanif Isma Nugraha
 * Version    : 1.1 (Tambah flash pop-up success/error dari session Laravel)
 * Updated    : 2026-12-30
 */

// 1. Flash pop-up otomatis dari session Laravel (success / error)
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swal === 'undefined') return;

    const flashSuccess = document.body.dataset.flashSuccess;
    const flashError   = document.body.dataset.flashError;

    if (flashSuccess) {
        Swal.fire({
            toast: true,
            position: 'top',
            icon: 'success',
            title: flashSuccess,
            showConfirmButton: false,
            timer: 1600,
            timerProgressBar: true
        });
    } else if (flashError) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: flashError,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Tutup'
        });
    }
});

// 2. Event delegation supaya konfirmasi tetap jalan di halaman 2+ DataTables
document.addEventListener('submit', function (e) {
    const deleteForm = e.target.closest('.form-delete');
    if (deleteForm) {
        e.preventDefault();
        const nama = deleteForm.dataset.nama || 'data ini';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: `Data ${nama} akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteForm.submit();
                }
            });
        } else if (window.confirm(`Yakin ingin menghapus ${nama}?`)) {
            deleteForm.submit();
        }
        return;
    }

    const selesaiForm = e.target.closest('.form-selesai');
    if (selesaiForm) {
        e.preventDefault();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Selesaikan reservasi?',
                text: 'Status studio akan otomatis kembali menjadi Tersedia.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Selesai!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    selesaiForm.submit();
                }
            });
        } else if (window.confirm('Selesaikan reservasi ini? Status studio akan kembali menjadi Tersedia.')) {
            selesaiForm.submit();
        }
    }
});

// 3. Inisialisasi DataTables (hanya dijalankan jika ada tabel .datatable)
$(function () {
    if ($.fn.DataTable && $('.datatable').length) {
        $('.datatable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
            },
            pageLength: 10,
            columnDefs: [
                // Matikan fitur sorting pada kolom paling kanan (kolom Aksi)
                { orderable: false, targets: -1 }
            ]
        });
    }
});