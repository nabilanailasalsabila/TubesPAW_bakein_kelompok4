/* ==========================================================
   pesanan.js : hitung harga otomatis dan penghitung karakter
   pada form pesan custom cake. Pemilik: Nabila Naila Salsabila
   ========================================================== */
(function () {
    'use strict';

    var form = document.querySelector('[data-order-form]');
    if (!form) { return; }

    var rupiah = function (n) { return 'Rp' + Number(n || 0).toLocaleString('id-ID'); };
    var set = function (key, text) {
        var el = form.querySelector('[data-summary="' + key + '"]');
        if (el) { el.textContent = text; }
    };

    function update() {
        var size = form.querySelector('input[name="cake_size_id"]:checked');
        var flavor = form.querySelector('input[name="flavor_id"]:checked');
        var sizePrice = size ? Number(size.dataset.price) : 0;
        var flavorPrice = flavor ? Number(flavor.dataset.price) : 0;
        set('size', size ? size.dataset.label : 'Belum dipilih');
        set('size-price', rupiah(sizePrice));
        set('flavor', flavor ? flavor.dataset.label : 'Belum dipilih');
        set('flavor-price', rupiah(flavorPrice));
        set('total', rupiah(sizePrice + flavorPrice));
    }

    form.addEventListener('change', update);
    update();

    // Penghitung karakter tulisan kue
    form.querySelectorAll('[data-counter]').forEach(function (input) {
        var out = document.getElementById(input.dataset.counter);
        var sync = function () { if (out) { out.textContent = input.value.length; } };
        input.addEventListener('input', sync);
        sync();
    });

    // Cegah kirim jika rasa atau ukuran belum dipilih
    form.addEventListener('submit', function (e) {
        var missing = [];
        if (!form.querySelector('input[name="flavor_id"]:checked')) { missing.push('rasa'); }
        if (!form.querySelector('input[name="cake_size_id"]:checked')) { missing.push('ukuran'); }
        if (missing.length) {
            e.preventDefault();
            if (window.BakeIn) { window.BakeIn.toast('Pilih ' + missing.join(' dan ') + ' kue terlebih dahulu.', 'error'); }
        }
    });
})();