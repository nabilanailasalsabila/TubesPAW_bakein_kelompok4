{{-- Laporan penjualan. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Laporan')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Rekap transaksi yang sudah dibayar')

@section('content')
<div class="card mb-4">
    <form method="GET" class="card-body report-filter" novalidate>
        <div class="field @error('from') has-error @enderror">
            <label class="label" for="from">Dari tanggal</label>
            <input class="input" type="date" id="from" name="from" value="{{ $from }}" max="{{ now()->toDateString() }}">
            @error('from')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field @error('to') has-error @enderror">
            <label class="label" for="to">Sampai tanggal</label>
            <input class="input" type="date" id="to" name="to" value="{{ $to }}" max="{{ now()->toDateString() }}">
            @error('to')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label class="label" for="channel">Kanal</label>
            <select class="select" id="channel" name="channel">
                <option value="">Semua kanal</option>
                <option value="online" @selected(request('channel') === 'online')>Pesanan online</option>
                <option value="pos" @selected(request('channel') === 'pos')>Kasir POS</option>
            </select>
        </div>
        <div class="report-actions">
            <button type="submit" class="btn btn-primary"><x-icon name="filter"/> Terapkan</button>
            <a href="{{ route('laporan.export', request()->only('from', 'to', 'channel')) }}" class="btn btn-outline"><x-icon name="download"/> Ekspor CSV</a>
        </div>
    </form>
</div>

<div class="grid-4">
    <div class="card stat"><span class="stat-label">Total omzet</span><strong class="stat-value">{{ rupiah($summary['revenue']) }}</strong></div>
    <div class="card stat"><span class="stat-label">Jumlah transaksi</span><strong class="stat-value">{{ $summary['count'] }}</strong></div>
    <div class="card stat"><span class="stat-label">Rata-rata transaksi</span><strong class="stat-value">{{ rupiah($summary['average']) }}</strong></div>
    <div class="card stat">
        <span class="stat-label">Online dan POS</span>
        <strong class="stat-value small-value">{{ rupiah($summary['online']) }}</strong>
        <span class="subtle xsmall">POS {{ rupiah($summary['pos']) }}</span>
    </div>
</div>

<div class="detail-grid mt-6">
    <div class="card">
        <div class="card-head"><h2 class="h4">Rincian transaksi</h2></div>
        @if ($orders->isEmpty())
            <div class="empty"><span class="empty-icon"><x-icon name="chart" class="icon-lg"/></span><h3>Tidak ada transaksi</h3><p>Coba ubah rentang tanggal atau kanal.</p></div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Kanal</th><th>Metode</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>@if ($order->channel === 'online')<a class="code-link" href="{{ safe_route('admin.pesanan.show', $order) }}">{{ $order->code }}</a>@else<a class="code-link" href="{{ route('struk.show', $order) }}" target="_blank">{{ $order->code }}</a>@endif</td>
                            <td class="nowrap">{{ tanggal($order->created_at, 'j M Y, H.i') }}</td>
                            <td><span class="badge {{ $order->channel === 'pos' ? 'badge-brand' : 'badge-amber' }}">{{ $order->channel === 'pos' ? 'POS' : 'Online' }}</span></td>
                            <td>{{ $order->latestPayment?->method?->name }}</td>
                            <td class="money text-right">{{ rupiah($order->total) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-foot row-between">
                <span class="muted small">{{ $orders->total() }} transaksi</span>
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <div class="card card-pad">
        <h2 class="h4 mb-4">Per metode pembayaran</h2>
        @php $max = max(1, (int) $byMethod->max('total_amount')); @endphp
        @forelse ($byMethod as $row)
            <div class="method-bar">
                <div class="row-between small"><span>{{ $row->name }} <span class="subtle">({{ $row->total_trx }})</span></span><strong>{{ rupiah($row->total_amount) }}</strong></div>
                <span class="method-track"><span style="width: {{ round($row->total_amount / $max * 100) }}%"></span></span>
            </div>
        @empty
            <p class="muted small">Belum ada data.</p>
        @endforelse
    </div>
</div>
@endsection
