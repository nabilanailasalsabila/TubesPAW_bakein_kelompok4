
{{-- Daftar metode pembayaran. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@section('title', 'Metode Pembayaran')
@section('page_title', 'Metode Pembayaran')
@section('page_subtitle', 'Atur QRIS, rekening transfer, dan pembayaran di kasir')

@section('content')
<div class="content-head">
    <div>
        <h2>Daftar metode</h2>
        <p>Metode aktif tampil di halaman bayar pelanggan dan Kasir POS sesuai pengaturannya.</p>
    </div>
    <a href="{{ route('metode-bayar.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah metode</a>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" class="toolbar">
            <select class="select" name="type" aria-label="Filter jenis" onchange="this.form.submit()">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\PaymentMethod::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>
    @if ($methods->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="wallet" class="icon-lg"/></span><h3>Belum ada metode</h3><p>Tambahkan metode pembayaran pertama.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Metode</th><th>Jenis</th><th>Detail</th><th>Dipakai di</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($methods as $method)
                    <tr>
                        <td>
                            <div class="product-cell">
                                <span class="thumb-art method-thumb">@if ($method->qrisUrl())
                                    <img src="{{ $method->qrisUrl() }}" alt="" class="thumb">@else<x-icon name="{{ $method->type === 'tunai' ? 'cash' : 'card' }}"/>@endif</span>
                                <div><strong>{{ $method->name }}</strong><span>{{ $method->payments_count }} transaksi</span></div>
                            </div>
                        </td>
                        <td>{{ $method->typeLabel() }}</td>
                        <td class="small">
                            @if ($method->type === 'transfer'){{ $method->bank_name }} {{ $method->account_number }}<br><span class="subtle">a.n. {{ $method->account_name }}</span>
                            @elseif ($method->type === 'qris')Gambar QRIS terpasang
                            @else<span class="subtle">Dibayar di outlet</span>@endif
                        </td>
                        <td class="small">
                            @if ($method->for_online)<span class="badge badge-amber">Online</span>@endif
                            @if ($method->for_pos)<span class="badge badge-brand">POS</span>@endif
                        </td>
                        <td>@if ($method->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('metode-bayar.edit', $method) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('metode-bayar.destroy', $method) }}" data-confirm="Hapus {{ $method->name }}?" data-confirm-text="Metode yang sudah dipakai transaksi tidak bisa dihapus, cukup dinonaktifkan." data-confirm-ok="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $method->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot row-between">
            <span class="muted small">{{ $methods->total() }} metode</span>
            {{ $methods->links() }}
        </div>
    @endif
</div>
@endsection
