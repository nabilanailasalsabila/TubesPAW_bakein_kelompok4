@extends('layouts.dashboard')
@section('title', 'Ukuran Kue')
@section('page_title', 'Ukuran Kue')
@section('page_subtitle', 'Pilihan ukuran dan harga dasar custom cake')

@section('content')
<div class="content-head">
    <div><h2>Daftar ukuran</h2><p>Harga custom cake dihitung dari harga ukuran ditambah tambahan harga rasa.</p></div>
    <a href="{{ route('ukuran.create') }}" class="btn btn-primary"><x-icon name="plus"/> Tambah ukuran</a>
</div>
<div class="card">
    @if ($sizes->isEmpty())
        <div class="empty"><span class="empty-icon"><x-icon name="ruler" class="icon-lg"/></span><h3>Belum ada ukuran</h3><p>Tambahkan ukuran agar pelanggan bisa memesan.</p></div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Diameter</th><th>Porsi</th><th>Harga dasar</th><th>Dipakai</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
                <tbody>
                @foreach ($sizes as $size)
                    <tr>
                        <td><strong>{{ $size->diameter_cm }} cm</strong> @if ($size->is_popular)<span class="badge badge-amber">Paling laris</span>@endif</td>
                        <td>{{ $size->portions }} porsi</td>
                        <td class="money">{{ rupiah($size->price) }}</td>
                        <td>{{ $size->order_items_count }} pesanan</td>
                        <td>@if ($size->is_active)<span class="badge badge-success badge-dot">Aktif</span>@else<span class="badge badge-dot">Nonaktif</span>@endif</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('ukuran.edit', $size) }}" class="btn btn-outline btn-sm"><x-icon name="edit" class="icon-sm"/> Ubah</a>
                                <form method="POST" action="{{ route('ukuran.destroy', $size) }}" data-confirm="Hapus ukuran {{ $size->diameter_cm }} cm?" data-confirm-ok="Ya, hapus">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus ukuran {{ $size->diameter_cm }} cm"><x-icon name="trash" class="icon-sm"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-foot">{{ $sizes->links() }}</div>
    @endif
</div>
@endsection