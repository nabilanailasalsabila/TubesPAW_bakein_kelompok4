/* ==========================================================
auth.js : validasi sisi klien form akun (opsional,
validasi utama tetap di server lewat FormRequest)
Pemilik: Abiyyu Wahyu Adji
========================================================== */
(function () {
'use strict';
// Lihat/sembunyikan kata sandi
document.addEventListener('click', function (e) {
var btn = e.target.closest('[data-toggle-password]');
if (!btn) { return; }
var input = document.getElementById(btn.dataset.togglePassword);
var show = input.type === 'password';
input.type = show ? 'text' : 'password';
btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');});
    // Nama lengkap tidak boleh berupa email atau berisi angka
    var NAME_RE = /^[A-Za-zÀ-ÿ\s.'-]+$/;
    function checkName(input) {
        var error = document.querySelector('[data-error-for="' + input.name + '"]');
        var value = input.value.trim();
        var message = '';
        if (value.indexOf('@') !== -1) {
            message = 'Nama lengkap tidak boleh diisi alamat email.';
        } else if (value.length > 0 && !NAME_RE.test(value)) {
            message = 'Nama lengkap hanya boleh berisi huruf dan spasi.';
        } else if (value.length > 0 && value.length < 3) {
            message = 'Nama lengkap minimal 3 karakter.';
        }
        input.setCustomValidity(message);
        if (error) {
            error.textContent = message;
            error.classList.toggle('hidden', message === '');
            input.closest('.field').classList.toggle('has-error', message !== '');
        }
        return message === '';
    }
    document.querySelectorAll('[data-person-name]').forEach(function (input) {
        input.addEventListener('input', function () { checkName(input); });
        input.addEventListener('blur', function () { checkName(input); });
    });
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var ok = true;
            form.querySelectorAll('[data-person-name]').forEach(function (input) {
                if (!checkName(input)) { ok = false; }
            });
            var pass = form.querySelector('#password');
            var confirm = form.querySelector('#password_confirmation');
            if (pass && confirm && confirm.value && pass.value !== confirm.value) {
                ok = false;
                if (window.BakeIn) { window.BakeIn.toast('Konfirmasi kata sandi belum sama.', 'error'); }
            }
            if (!ok) {
                e.preventDefault();
                if (window.BakeIn) { window.BakeIn.toast('Periksa kembali isian yang ditandai merah.', 'error'); }
            }
        });
    });
})();