
/* ==========================================================
   upload-bukti.js : ganti detail metode bayar (QRIS atau rekening)
   dan validasi bukti sebelum dikirim. Pemilik: Davina Farodisa
   ========================================================== */
(function () {
    'use strict';

    var form = document.querySelector('[data-pay-form]');
    if (!form) { return; }

    form.addEventListener('change', function (e) {
        if (e.target.name === 'payment_method_id') {
            form.querySelectorAll('.method-detail').forEach(function (el) {
                el.classList.add('hidden');
            });
            var target = document.getElementById(e.target.dataset.methodTarget);
            if (target) { target.classList.remove('hidden'); }
        }
        if (e.target.name === 'proof_image') {
            var hint = form.querySelector('[data-upload-hint]');
            if (hint) { hint.classList.toggle('hidden', e.target.files.length > 0 && e.target.value !== ''); }
        }
    });

    form.addEventListener('submit', function (e) {
        var file = form.querySelector('input[name="proof_image"]');
        if (!file.files.length) {
            e.preventDefault();
            if (window.BakeIn) { window.BakeIn.toast('Unggah foto bukti pembayaran terlebih dahulu.', 'error'); }
        }
    });
})();
