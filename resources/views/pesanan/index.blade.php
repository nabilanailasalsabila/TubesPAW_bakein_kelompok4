{{-- Riwayat pesanan pelanggan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Pesanan Saya')

@section('content')
<section class="page">
    <div class="container">
        <div class="page-head row-between">
            <div>
                <span class="eyebrow">Akun saya</span>
                <h1 class="display">Pesanan saya</h1>
                <p class="muted">Pantau pembayaran dan proses pembuatan kuemu di sini.</p>
            </div>
            <a href="{{ route('pesan.create') }}" class="btn btn-amber"><x-icon name="plus"/> Pesan custom cake</a>
        </div>

        <div class="chips mb-4">
            <a href="{{ route('pesanan.index') }}" class="chip {{ request('status') ? '' : 'is-active' }}">Semua</a>
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                <a href="{{ route('pesanan.index', ['status' => $key]) }}" class="chip {{ request('status') === $key ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($orders->isEmpty())
            <div class="card empty">
                <span class="empty-icon"><x-icon name="clipboard" class="icon-lg"/></span>
                <h3>Belum ada pesanan</h3>
                <p>Pesan custom cake pertamamu, kami buatkan sesuai keinginan.</p>
                <a href="{{ route('pesan.create') }}" class="btn btn-amber">Pesan sekarang</a>
            </div>
        @else
            <div class="order-list">
                @foreach ($orders as $order)
                    @php $item = $order->items->first(); @endphp
                    <article class="card order-card">
                        <div class="order-card-main">
                            <div class="row-between">
                                <span class="code-link">{{ $order->code }}</span>
                                @include('partials.status-badge', ['status' => $order->status])
                            </div>
                            <h3>{{ $item?->item_name }}</h3>
                            <p class="muted small">{{ $item?->cakeSize?->label() }} @if ($item?->flavor) dengan rasa {{ $item->flavor->name }} @endif</p>
                            <p class="small inline-icon"><x-icon name="calendar" class="icon-sm"/> Diambil {{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</p>
                            @if ($order->latestPayment?->status === 'ditolak')
                                <p class="small text-danger inline-icon"><x-icon name="alert" class="icon-sm"/> Bukti bayar ditolak: {{ $order->latestPayment->note }}</p>
                            @endif
                        </div>
                        <div class="order-card-side">
                            <span class="subtle xsmall">Total</span>
                            <strong class="money">{{ rupiah($order->total) }}</strong>
                            <div class="actions">
                                @if ($order->status === 'menunggu_pembayaran' && Route::has('pembayaran.create'))
                                    <a href="{{ safe_route('pembayaran.create', $order) }}" class="btn btn-amber btn-sm">Bayar</a>
                                @endif
                                <a href="{{ route('pesanan.show', $order) }}" class="btn btn-outline btn-sm">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</section>
@endsection
