{{-- Daftar pesanan online untuk admin dan kasir. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Pesanan Online')
@section('page_title', 'Pesanan Online')
@section('page_subtitle', 'Verifikasi pembayaran dan setujui pesanan custom cake')

@section('content')
@php
    $tabs = ['menunggu_verifikasi' => 'Perlu verifikasi', 'menunggu_pembayaran' => 'Menunggu bayar', 'disetujui' => 'Disetujui', 'diproses' => 'Diproses', 'siap_diambil' => 'Siap diambil', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'semua' => 'Semua'];
@endphp
<div class="card">
    <div class="card-head stack" style="--gap: var(--sp-3)">
        <nav class="tabs" aria-label="Filter status">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.pesanan.index', ['status' => $key]) }}" class="tab {{ $status === $key ? 'is-active' : '' }}">
                    {{ $label }}
                    @if ($key !== 'semua' && ($counts[$key] ?? 0) > 0)<span class="tab-count">{{ $counts[$key] }}</span>@endif
                </a>
            @endforeach
        </nav>
        <form method="GET" class="toolbar">
            <input type="hidden" name="status" value="{{ $status }}">
            <label class="search">
                <x-icon name="search" class="icon icon-sm"/>
                <span class="visually-hidden">Cari pesanan</span>
                <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, atau nomor WA">
            </label>
        </form>
    </div>

    @if ($orders->isEmpty())
        <div class="empty">
            <span class="empty-icon"><x-icon name="clipboard" class="icon-lg"/></span>
            <h3>Tidak ada pesanan</h3>
            <p>Belum ada pesanan dengan status ini.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Pesanan</th><th>Jadwal ambil</th><th>Total</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($orders as $order)
                    @php $item = $order->items->first(); @endphp
                    <tr>
                        <td><a href="{{ route('admin.pesanan.show', $order) }}" class="code-link">{{ $order->code }}</a></td>
                        <td><strong>{{ $order->customer_name }}</strong><br><span class="subtle xsmall">{{ $order->customer_phone }}</span></td>
                        <td>{{ $item?->item_name }}<br><span class="subtle xsmall">{{ $item?->cakeSize?->label() }}, {{ $item?->flavor?->name }}</span></td>
                        <td class="nowrap">{{ tanggal($order->pickup_at, 'j M Y') }}<br><span class="subtle xsmall">{{ $order->pickup_at?->format('H.i') }}</span></td>
                        <td class="money">{{ rupiah($order->total) }}</td>
                        <td>@include('partials.status-badge', ['status' => $order->status])</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.pesanan.show', $order) }}" class="btn {{ $order->status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $order->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">Menampilkan {{ $orders->firstItem() }} sampai {{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan</span>
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection