/* ==========================================================
   ui.js : toast, modal konfirmasi kustom, menu mobile,
   preview gambar, tombol salin. Tanpa alert()/confirm().
   Pemilik: Galih Irgy Fachridza
   ========================================================== */
(function () {
    'use strict';

    var ICONS = {
        success: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
        error: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 7v6M12 17h.01"/></svg>',
        info: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 11v6M12 7h.01"/></svg>'
    };

    /* ---------- Toast ---------- */
    function toast(message, type) {
        type = type || 'success';
        var stack = document.getElementById('toast-stack');
        if (!stack) { return; }
        var el = document.createElement('div');
        el.className = 'toast is-' + type;
        el.setAttribute('role', type === 'error' ? 'alert' : 'status');
        el.innerHTML = '<span class="toast-icon">' + (ICONS[type] || ICONS.info) + '</span>' +
            '<span class="toast-text"></span>' +
            '<button type="button" class="toast-close" aria-label="Tutup notifikasi">&times;</button>';
        el.querySelector('.toast-text').textContent = message;
        stack.appendChild(el);
        var remove = function () {
            el.classList.add('is-leaving');
            setTimeout(function () { el.remove(); }, 200);
        };
        el.querySelector('.toast-close').addEventListener('click', remove);
        setTimeout(remove, 5000);
    }
    window.BakeIn = { toast: toast, confirm: openConfirm };

    /* ---------- Modal konfirmasi ---------- */
    var modal, pending;

    function openConfirm(options, onConfirm) {
        modal = modal || document.getElementById('confirm-modal');
        if (!modal) { onConfirm(); return; }
        modal.querySelector('#confirm-title').textContent = options.title || 'Yakin ingin melanjutkan?';
        modal.querySelector('#confirm-text').textContent = options.text || '';
        var ok = modal.querySelector('#confirm-ok');
        ok.textContent = options.ok || 'Ya, lanjutkan';
        ok.className = 'btn ' + (options.tone === 'primary' ? 'btn-primary' : 'btn-danger');
        modal.querySelector('#confirm-icon').classList.toggle('is-info', options.tone === 'primary');
        pending = onConfirm;
        modal.classList.add('is-open');
        ok.focus();
    }

    function closeConfirm() {
        if (modal) { modal.classList.remove('is-open'); }
        pending = null;
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-modal-cancel]') || e.target === modal) { closeConfirm(); }
        if (e.target.closest('#confirm-ok') && pending) {
            var fn = pending;
            closeConfirm();
            fn();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeConfirm();
            document.querySelectorAll('.modal-backdrop.is-open').forEach(function (m) { m.classList.remove('is-open'); });
        }
    });

    // Form dengan atribut data-confirm akan meminta konfirmasi lewat modal kustom.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches('[data-confirm]') || form.dataset.confirmed === '1') { return; }
        e.preventDefault();
        openConfirm({
            title: form.dataset.confirm,
            text: form.dataset.confirmText || 'Tindakan ini tidak bisa dibatalkan.',
            ok: form.dataset.confirmOk,
            tone: form.dataset.confirmTone
        }, function () {
            form.dataset.confirmed = '1';
            if (form.requestSubmit) { form.requestSubmit(e.submitter || undefined); } else { form.submit(); }
        });
    }, true);

    // Modal umum: [data-open-modal="id"] dan [data-close-modal]
    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-open-modal]');
        if (opener) {
            var target = document.getElementById(opener.dataset.openModal);
            if (target) { target.classList.add('is-open'); }
        }
        var closer = e.target.closest('[data-close-modal]');
        if (closer) { closer.closest('.modal-backdrop').classList.remove('is-open'); }
        if (e.target.classList && e.target.classList.contains('modal-backdrop') && e.target.id !== 'confirm-modal') {
            e.target.classList.remove('is-open');
        }
    });

    /* ---------- Menu mobile ---------- */
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-nav-toggle]')) {
            document.getElementById('nav').classList.toggle('is-open');
        }
        if (e.target.closest('[data-sidebar-toggle]')) {
            document.getElementById('dash').classList.add('is-nav-open');
        }
        if (e.target.closest('[data-sidebar-close]')) {
            document.getElementById('dash').classList.remove('is-nav-open');
        }
    });

    /* ---------- Preview gambar sebelum diunggah ---------- */
    document.addEventListener('change', function (e) {
        var input = e.target;
        if (!input.matches('input[type="file"][data-preview]')) { return; }
        var target = document.getElementById(input.dataset.preview);
        var file = input.files && input.files[0];
        if (!target || !file) { return; }
        if (file.size > 2 * 1024 * 1024) {
            toast('Ukuran gambar maksimal 2 MB.', 'error');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function (ev) {
            target.src = ev.target.result;
            target.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
        var label = document.querySelector('[data-file-name="' + input.id + '"]');
        if (label) { label.textContent = file.name; }
    });

    /* ---------- Tombol salin ---------- */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-copy]');
        if (!btn) { return; }
        var text = btn.dataset.copy;
        var done = function () { toast('Disalin: ' + text, 'info'); };
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(done, done);
        } else {
            done();
        }
    });

    /* ---------- Toast dari session flash ---------- */
    document.addEventListener('DOMContentLoaded', function () {
        var data = document.getElementById('flash-data');
        if (!data) { return; }
        try {
            JSON.parse(data.textContent || '[]').forEach(function (t) { toast(t.message, t.type); });
        } catch (err) { /* abaikan */ }
    });
})();
