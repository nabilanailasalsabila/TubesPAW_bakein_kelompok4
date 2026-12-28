/* ==========================================================
   kasir.js : keranjang Kasir POS, hitung pajak, kembalian,
   dan filter produk. Pemilik: Davina Farodisa
   ========================================================== */
(function () {
    'use strict';

    var root = document.querySelector('[data-pos]');
    if (!root) { return; }

    var form = root.querySelector('[data-pos-form]');
    var list = root.querySelector('[data-cart-list]');
    var empty = root.querySelector('[data-cart-empty]');
    var inputs = root.querySelector('[data-pos-inputs]');
    var cashField = root.querySelector('[data-pos-cash]');
    var cashInput = document.getElementById('cash_received');
    var quick = root.querySelector('[data-quick-cash]');
    var qrisBox = root.querySelector('[data-pos-qris]');
    var submit = root.querySelector('[data-pos-submit]');
    var taxRate = Number(root.dataset.tax || 0);
    var cart = {};
    var total = 0;

    var rupiah = function (n) { return 'Rp' + Number(n || 0).toLocaleString('id-ID'); };
    var text = function (sel, value) { root.querySelector(sel).textContent = value; };
    var method = function () { return form.querySelector('input[name="payment_method_id"]:checked'); };

    function render() {
        list.innerHTML = '';
        inputs.innerHTML = '';
        var subtotal = 0;
        var ids = Object.keys(cart);

        ids.forEach(function (id, index) {
            var item = cart[id];
            subtotal += item.price * item.qty;

            var li = document.createElement('li');
            li.innerHTML = '<div><div class="cart-name"></div><div class="cart-price"></div></div>' +
                '<div class="qty"><button type="button" data-dec aria-label="Kurangi">&minus;</button><span></span><button type="button" data-inc aria-label="Tambah">+</button></div>';
            li.querySelector('.cart-name').textContent = item.name;
            li.querySelector('.cart-price').textContent = item.qty + ' x ' + rupiah(item.price) + ' = ' + rupiah(item.qty * item.price);
            li.querySelector('.qty span').textContent = item.qty;
            li.querySelector('[data-dec]').addEventListener('click', function () { change(id, -1); });
            li.querySelector('[data-inc]').addEventListener('click', function () { change(id, 1); });
            list.appendChild(li);

            inputs.insertAdjacentHTML('beforeend',
                '<input type="hidden" name="items[' + index + '][product_id]" value="' + id + '">' +
                '<input type="hidden" name="items[' + index + '][qty]" value="' + item.qty + '">');
        });

        var tax = Math.round(subtotal * taxRate);
        total = subtotal + tax;
        text('[data-pos-subtotal]', rupiah(subtotal));
        text('[data-pos-tax]', rupiah(tax));
        text('[data-pos-total]', rupiah(total));
        empty.classList.toggle('hidden', ids.length > 0);
        renderQuickCash();
        updateChange();
    }

    function change(id, delta) {
        var item = cart[id];
        if (!item) { return; }
        var next = item.qty + delta;
        if (next > item.stock) {
            window.BakeIn.toast('Stok ' + item.name + ' hanya ' + item.stock + '.', 'error');
            return;
        }
        if (next <= 0) { delete cart[id]; } else { item.qty = next; }
        render();
    }

    function renderQuickCash() {
        quick.innerHTML = '';
        if (!total) { return; }
        var options = [total];
        [20000, 50000, 100000].forEach(function (step) {
            var rounded = Math.ceil(total / step) * step;
            if (options.indexOf(rounded) === -1) { options.push(rounded); }
        });
        options.slice(0, 4).forEach(function (value, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = i === 0 ? 'Uang pas' : rupiah(value);
            b.addEventListener('click', function () { cashInput.value = value; updateChange(); });
            quick.appendChild(b);
        });
    }

    function updateChange() {
        var m = method();
        var isCash = m && m.dataset.type === 'tunai';
        cashField.classList.toggle('hidden', !isCash);
        if (qrisBox) { qrisBox.classList.toggle('hidden', !(m && m.dataset.type === 'qris') || !total); }
        var cash = Number(cashInput.value || 0);
        var changeValue = cash - total;
        text('[data-pos-change]', changeValue >= 0 ? rupiah(changeValue) : 'Kurang ' + rupiah(-changeValue));
        submit.disabled = total === 0 || (isCash && cash < total);
    }

    root.querySelectorAll('[data-product]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.dataset.id;
            if (cart[id]) { change(id, 1); return; }
            cart[id] = { name: btn.dataset.name, price: Number(btn.dataset.price), stock: Number(btn.dataset.stock), qty: 1 };
            render();
        });
    });

    root.querySelector('[data-pos-clear]').addEventListener('click', function () { cart = {}; render(); });
    form.addEventListener('change', updateChange);
    cashInput.addEventListener('input', updateChange);

    // Pencarian dan filter kategori
    var search = root.querySelector('[data-pos-search]');
    var activeCategory = '';

    function filter() {
        var q = search.value.trim().toLowerCase();
        root.querySelectorAll('[data-product]').forEach(function (btn) {
            var match = btn.dataset.name.toLowerCase().indexOf(q) !== -1 && (!activeCategory || btn.dataset.category === activeCategory);
            btn.classList.toggle('is-hidden', !match);
        });
    }

    search.addEventListener('input', filter);
    root.querySelectorAll('[data-pos-filter]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            root.querySelectorAll('[data-pos-filter]').forEach(function (c) { c.classList.remove('is-active'); });
            chip.classList.add('is-active');
            activeCategory = chip.dataset.posFilter;
            filter();
        });
    });

    render();
})();