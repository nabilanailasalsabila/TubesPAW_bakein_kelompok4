{{-- Detail pesanan pelanggan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Pesanan '.$order->code)

@section('content')
@php $item = $order->items->first(); $payment = $order->payments->first(); @endphp
<section class="page">
    <div class="container">
        <a href="{{ route('pesanan.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke pesanan saya</a>
        <div class="page-head row-between">
            <div>
                <span class="eyebrow">Kode pesanan</span>
                <h1 class="display">{{ $order->code }}</h1>
                <p class="muted">Dibuat {{ tanggal($order->created_at) }}</p>
            </div>
            @include('partials.status-badge', ['status' => $order->status])
        </div>

        @if ($payment?->status === 'ditolak' && $order->status === 'menunggu_pembayaran')
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div><strong>Bukti bayar ditolak.</strong> {{ $payment->note }} Silakan unggah ulang bukti yang benar.</div></div>
        @endif

        <div class="detail-layout">
            <div class="stack" style="--gap: var(--sp-5)">
                <div class="card card-pad">
                    <h2 class="h4 mb-4">Status pesanan</h2>
                    @include('pesanan._timeline')
                </div>

                <div class="card card-pad">
                    <h2 class="h4 mb-4">Detail kue</h2>
                    <dl class="kv">
                        <dt>Desain</dt><dd>{{ $item?->item_name }}</dd>
                        <dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd>
                        <dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd>
                        <dt>Tulisan</dt><dd>{{ $item?->cake_text ?: 'Tanpa tulisan' }}</dd>
                        <dt>Catatan</dt><dd>{{ $item?->decoration_notes ?: 'Tidak ada catatan' }}</dd>
                        <dt>Jadwal ambil</dt><dd>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</dd>
                        <dt>Pemesan</dt><dd>{{ $order->customer_name }}, {{ $order->customer_phone }}</dd>
                    </dl>
                    @if ($item?->referenceUrl())
                        <p class="label mt-4">Gambar referensi</p>
                        <img src="{{ $item->referenceUrl() }}" alt="Gambar referensi kue" class="ref-image mt-2">
                    @endif
                </div>
            </div>

            <aside class="stack" style="--gap: var(--sp-5)">
                <div class="card card-pad stack" style="--gap: var(--sp-3)">
                    <h2 class="h4">Pembayaran</h2>
                    <div class="summary-total"><span>Total</span><strong>{{ rupiah($order->total) }}</strong></div>
                    @if ($payment)
                        <dl class="kv">
                            <dt>Metode</dt><dd>{{ $payment->method?->name }}</dd>
                            <dt>Status</dt><dd>{{ $payment->statusLabel() }}</dd>
                        </dl>
                    @else
                        <p class="muted small">Belum ada pembayaran.</p>
                    @endif
                    @if ($order->status === 'menunggu_pembayaran' && Route::has('pembayaran.create'))
                        <a href="{{ safe_route('pembayaran.create', $order) }}" class="btn btn-amber btn-block"><x-icon name="wallet"/> {{ $payment ? 'Unggah ulang bukti bayar' : 'Bayar sekarang' }}</a>
                    @endif
                    @if (in_array($order->status, ['disetujui', 'diproses', 'siap_diambil', 'selesai']) && Route::has('struk.show'))
                        <a href="{{ safe_route('struk.show', $order) }}" class="btn btn-outline btn-block" target="_blank"><x-icon name="printer"/> Lihat struk</a>
                    @endif
                </div>

                @can('update', $order)
                    <div class="card card-pad stack" style="--gap: var(--sp-3)">
                        <h2 class="h4">Kelola pesanan</h2>
                        <p class="muted small">Pesanan masih bisa diubah atau dibatalkan sebelum dibayar.</p>
                        <a href="{{ route('pesanan.edit', $order) }}" class="btn btn-outline btn-block"><x-icon name="edit"/> Ubah pesanan</a>
                        <form method="POST" action="{{ route('pesanan.cancel', $order) }}" data-confirm="Batalkan pesanan {{ $order->code }}?" data-confirm-text="Pesanan yang dibatalkan tidak bisa dipulihkan." data-confirm-ok="Ya, batalkan">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-ghost btn-block text-danger"><x-icon name="x"/> Batalkan pesanan</button>
                        </form>
                    </div>
                @endcan
            </aside>
        </div>
    </div>
</section>
@endsection