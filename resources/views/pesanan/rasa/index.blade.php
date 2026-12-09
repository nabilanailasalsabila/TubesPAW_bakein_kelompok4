@extends('layouts.dashboard')
@section('title', 'Rasa Kue')
@section('page_title', 'Rasa Kue')
@section('page_subtitle', 'Pilihan rasa di form pesan custom cake')

@section('content')
<div class="content-head">
    <div><h2>Daftar rasa</h2><p>Rasa aktif tampil di form pemesanan pelanggan.</p></div>
    <a href="{{ route('rasa.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah rasa</a>
</div>
<div class="card">
    @if ($flavors->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="palette" class="icon-lg"/></span><h3>Belum ada rasa</h3><p>Tambahkan rasa agar pelanggan bisa memesan.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Rasa</th><th>Tambahan harga</th><th>Dipakai</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($flavors as $flavor)
                    <tr>
                        <td><div class="product-cell"><span class="dot" style="width:28px;height:28px;background: {{ $flavor->color }}"></span><div><strong>{{ $flavor->name }}</strong><span>{{ $flavor->description }}</span></div></div></td>
                        <td class="money">{{ $flavor->extra_price ? '+'.rupiah($flavor->extra_price) : 'Tanpa tambahan' }}</td>
                        <td>{{ $flavor->order_items_count }} pesanan</td>
                        <td>@if ($flavor->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('rasa.edit', $flavor) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('rasa.destroy', $flavor) }}" data-confirm="Hapus rasa {{ $flavor->name }}?" data-confirm-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $flavor->name }}"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">{{ $flavors->links() }}</div>
    @endif
</div>
@endsection