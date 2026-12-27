{{-- Kasir POS. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Kasir POS')
@section('page_title', 'Kasir POS')
@section('page_subtitle', 'Layani pembelian langsung di outlet')

@section('content')
@php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp
@if (session('struk'))
    <div class="alert alert-success mb-4">
        <x-icon name="check-circle"/>
        <div class="row-between w-full">
            <span>Transaksi <strong>{{ session('struk') }}</strong> tersimpan.</span>
            <a href="{{ route('struk.show', session('struk')) }}" target="_blank" class="btn btn-outline btn-sm"><x-icon name="printer" class="icon-sm"/> Cetak struk</a>
        </div>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger mb-4"><x-icon name="alert"/><div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
@endif

<div class="pos" data-pos data-tax="{{ \App\Http\Controllers\Pembayaran\KasirController::TAX_RATE }}">
    <section class="pos-products card">
        <div class="card-head stack" style="--gap: var(--sp-3)">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari produk</span>
                <input class="input" type="search" placeholder="Cari produk" data-pos-search>
            </label>
            <div class="chips">
                <button type="button" class="chip is-active" data-pos-filter="">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" class="chip" data-pos-filter="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>
        <div class="pos-grid card-body">
            @forelse ($products as $product)
                <button type="button" class="pos-item" data-product
                        data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                        data-stock="{{ $product->stock }}" data-category="{{ $product->category_id }}" @disabled($product->stock < 1)>
                    <span class="pos-art">@if ($product->imageUrl())<img src="{{ $product->imageUrl() }}" alt="">@else<x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>@endif</span>
                    <strong>{{ $product->name }}</strong>
                    <span class="money">{{ rupiah($product->price) }}</span>
                    <span class="xsmall {{ $product->stock < 1 ? 'text-danger' : ($product->stock <= 3 ? 'text-warning' : 'subtle') }}">{{ $product->stock < 1 ? 'Stok habis' : 'Stok '.$product->stock }}</span>
                </button>
            @empty
                <p class="muted">Belum ada produk outlet. Tambahkan di menu Produk & Stok.</p>
            @endforelse
        </div>
    </section>

    <form method="POST" action="{{ route('kasir.store') }}" class="pos-cart card" data-pos-form novalidate>
        @csrf
        <div class="card-head row-between"><h2 class="h4">Keranjang</h2><button type="button" class="btn btn-ghost btn-sm" data-pos-clear>Kosongkan</button></div>
        <div class="card-body stack" style="--gap: var(--sp-4)">
            <ul class="cart-list" data-cart-list></ul>
            <p class="cart-empty muted small" data-cart-empty>Belum ada produk. Ketuk produk di sebelah kiri untuk menambahkan.</p>

            <div class="field">
                <label class="label" for="customer_name">Nama pelanggan <span class="opt">(opsional)</span></label>
                <input class="input" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" maxlength="100" autocomplete="off" placeholder="Pelanggan Outlet">
            </div>

            <dl class="summary-list">
                <div><dt>Subtotal</dt><dd data-pos-subtotal>Rp0</dd></div>
                <div><dt>Pajak 10%</dt><dd data-pos-tax>Rp0</dd></div>
            </dl>
            <div class="summary-total"><span>Total</span><strong data-pos-total>Rp0</strong></div>

            <div class="field">
                <span class="label">Metode pembayaran</span>
                <div class="pay-pills">
                    @foreach ($methods as $method)
                        <label class="pay-pill">
                            <input type="radio" name="payment_method_id" value="{{ $method->id }}" data-type="{{ $method->type }}" @checked((int) old('payment_method_id', $methods->first()?->id) === $method->id)>
                            <span>{{ $method->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            @php $qris = $methods->firstWhere('type', 'qris'); @endphp
            @if ($qris?->qrisUrl())
                <div class="pos-qris hidden" data-pos-qris>
                    <img src="{{ $qris->qrisUrl() }}" alt="Kode QRIS untuk dipindai pelanggan" width="160" height="160">
                    <p class="small muted">Minta pelanggan memindai kode ini lalu cek notifikasi dana masuk sebelum menyimpan.</p>
                </div>
            @endif
            <div class="field" data-pos-cash>
                <label class="label" for="cash_received">Uang diterima</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="cash_received" name="cash_received" min="0" step="500" inputmode="numeric" value="{{ old('cash_received') }}"></div>
                <div class="quick-cash" data-quick-cash></div>
                <p class="help">Kembalian: <strong data-pos-change>Rp0</strong></p>
            </div>
            <div data-pos-inputs></div>
            <button type="submit" class="btn btn-primary btn-lg btn-block" data-pos-submit disabled><x-icon name="check-circle"/> Simpan transaksi</button>
        </div>
    </form>
</div>

<div class="card mt-6">
    <div class="card-head"><h2 class="h4">Transaksi hari ini</h2></div>
    @if ($recent->isEmpty())
        <p class="card-body muted small">Belum ada transaksi hari ini.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Waktu</th><th>Pelanggan</th><th>Metode</th><th>Total</th><th class="text-right">Struk</th></tr></thead>
                <tbody>
                @foreach ($recent as $trx)
                    <tr>
                        <td class="code-link">{{ $trx->code }}</td>
                        <td>{{ $trx->created_at->format('H.i') }}</td>
                        <td>{{ $trx->customer_name }}</td>
                        <td>{{ $trx->latestPayment?->method?->name }}</td>
                        <td class="money">{{ rupiah($trx->total) }}</td>
                        <td><div class="actions"><a href="{{ route('struk.show', $trx) }}" target="_blank" class="btn btn-ghost btn-sm" aria-label="Cetak struk {{ $trx->code }}"><x-icon name="printer" class="icon-sm"/></a></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/kasir.js') }}" defer></script>
@endpush