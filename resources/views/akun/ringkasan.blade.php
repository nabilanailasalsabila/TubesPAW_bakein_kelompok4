@extends('layouts.dashboard')
@section('title', 'Ringkasan Penjualan')
@section('page_title', 'Ringkasan Penjualan')
@section('page_subtitle', 'Pantau performa Bake In hari ini')
@section('content')
@php
    $hour = (int) now()->format('G');
    $greet = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp
<div class="content-head">
    <div>
        <h2>{{ $greet }}, {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}
</h2>
        <p>Berikut kondisi outlet Bake In per {{ tanggal(now(), 'l, j F Y') }}.</p>
    </div>
    <a href="{{ safe_route('kasir.index') }}" class="btn btn-primary"><x-icon name="store"/> Buka Kasir</a>
</div>
<div class="grid-4">
    <div class="card stat">
        <div class="stat-top">
            <span class="stat-icon"><x-icon name="coin"/></span>
            @if ($growth !== null)
                <span class="badge {{ $growth >= 0 ? 'badge-success' : 'badge-danger' }}">{{ $growth >= 0 ? '+' : '' }}{{ $growth }}% dari kemarin</span>
            @endif
        </div>
        <p class="stat-label">Pendapatan hari ini</p>
        <p class="stat-value money">{{ rupiah($revenueToday) }}</p>
    </div>
    <div class="card stat">
        <div class="stat-top"><span class="stat-icon is-blue"><x-icon name="file"/></span>
</div>
        <p class="stat-label">Transaksi lunas hari ini</p>
        <p class="stat-value">{{ $trxToday }}</p>
    </div>
    <a href="{{ safe_route('admin.pesanan.index', ['status' => 'menunggu_verifikasi']) }}" class="card stat">
        <div class="stat-top">
            <span class="stat-icon is-amber"><x-icon name="clipboard"/></span>
            @if ($pendingVerification > 0)<span class="badge badge-warning">Perlu dicek</span>@endif
        </div>
        <p class="stat-label">Menunggu verifikasi</p>
        <p class="stat-value">{{ $pendingVerification }}</p>
    </a>
    <div class="card stat">
        <div class="stat-top"><span class="stat-icon is-green"><x-icon name="trend"/></span>
</div>
        <p class="stat-label">Rata-rata per transaksi</p>
        <p class="stat-value money">{{ rupiah($avgOrder) }}</p>
    </div>
</div>
<div class="dash-grid">
    <section class="card">
        <div class="card-head">
            <div>
                <h3>Tren penjualan</h3>
                <p class="muted small">Pendapatan lunas 7 hari terakhir</p>
            </div>
            <span class="badge">7 hari</span>
        </div>
        <div class="card-body">
            <div class="bar-chart" role="img" aria-label="Grafik pendapatan 7 hari terakhir"> @foreach ($chart as $i => $day)
                    <div class="bar-col {{ $loop->last ? 'is-today' : '' }}">
                        <span class="bar-value">{{ $day['total'] > 0 ? number_format($day['total'] / 1000, 0, ',', '.').'rb' : '0' }}</span>
                        <span class="bar" style="height: {{ max(2, round($day['total'] / $chartMax * 100)) }}%" title="{{ $day['date'] }}: {{ rupiah($day['total']) }}"></span>
                    </div>
                @endforeach
            </div>
            <div class="bar-labels">
                @foreach ($chart as $day)
                    <span><strong>{{ $day['label'] }}</strong>{{ $day['date'] }}</span>
                @endforeach
            </div>
        </div>
    </section>
    <div class="stack" style="--gap: var(--sp-6)">
        <section class="card">
            <div class="card-head">
                <h3>Perlu perhatian</h3>
                <span class="badge badge-brand">{{ $inProduction }} di dapur</span>
            </div>
            <div class="card-body">
                @if ($attention->isEmpty())
                    <p class="muted small">Tidak ada pesanan yang perlu ditindaklanjuti.</p>
                @else
                    <div class="attention-list">
                        @foreach ($attention as $order)
                            <a href="{{ safe_route('admin.pesanan.show', $order) }}" class="attention-item">
                                <span class="stat-icon {{ $order->status === 'menunggu_verifikasi' ? 'is-amber' : ($order->status === 'siap_diambil' ? 'is-green' : '') }}"><x-icon :name="$order->status === 'menunggu_verifikasi' ? 'clock' : 'cake'" class="icon-sm"/></span>
                                <div>
                                    <strong>{{ $order->code }}, {{ $order->customer_name }}</strong>
                                    <span>{{ $order->statusLabel() }}, ambil {{ tanggal($order->pickup_at, 'j M H:i') }}</span>
                                </div>
                                <x-icon name="chevron-right" class="icon-sm"/>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        <section class="card">
            <div class="card-head">
                <h3>Stok menipis</h3>
                @if (Route::has('produk.index'))<a href="{{ safe_route('produk.index') }}" class="btn btn-ghost btn-sm">Kelola</a>@endif
            </div>
            <div class="card-body">
                @forelse ($lowStock as $product)
                    <div class="row-between small" style="padding:6px 0">
                        <span>{{ $product->name }}</span>
                        <span class="badge {{ $product->stock === 0 ? 'badge-danger' : 'badge-warning' }}">{{ $product->stockLabel() }}</span>
                    </div>
                @empty
                <p class="muted small">Semua stok produk aman.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection