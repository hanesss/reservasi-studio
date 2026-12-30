/*
 * Script     : public/js/sukses.js
 * Deskripsi  : Fitur salin kode booking ke clipboard pada halaman sukses reservasi.
 * Author     : Hanif Isma Nugraha
 * Version    : 1.0
 * Updated    : 2026-12-30
 */

document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copyKodeBtn');
    const kodeEl  = document.getElementById('kodeBookingText');

    if (!copyBtn || !kodeEl) return;

    function setCopiedState() {
        const originalHtml = copyBtn.dataset.originalHtml || copyBtn.innerHTML;
        copyBtn.dataset.originalHtml = originalHtml;
        copyBtn.classList.add('copied');
        copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin';

        setTimeout(function () {
            copyBtn.classList.remove('copied');
            copyBtn.innerHTML = originalHtml;
        }, 2000);
    }

    copyBtn.addEventListener('click', function () {
        const kode = kodeEl.textContent.trim();
        if (!kode) return;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(kode).then(setCopiedState).catch(function () {
                fallbackCopy(kode);
            });
        } else {
            fallbackCopy(kode);
        }
    });

    function fallbackCopy(text) {
        const tempInput = document.createElement('textarea');
        tempInput.value = text;
        tempInput.setAttribute('readonly', '');
        tempInput.style.position = 'fixed';
        tempInput.style.left = '-9999px';
        document.body.appendChild(tempInput);
        tempInput.select();

        try {
            document.execCommand('copy');
            setCopiedState();
        } catch (err) {
            // Biarkan pengguna menyalin manual jika browser memblokir clipboard
        }

        document.body.removeChild(tempInput);
    }
});