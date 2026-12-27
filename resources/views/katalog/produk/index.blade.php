@extends('layouts.dashboard')

@section('title', 'Produk & Stok')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Kelola katalog dan stok outlet')

@section('content')
    @php $colors = ['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b']; @endphp

    <div class="content-head">
        <div>
            <h2>Daftar produk</h2>
            <p>Produk yang aktif tampil di katalog pengunjung dan di Kasir POS.</p>
        </div>
        <a href="{{ route('produk.create') }}" class="btn btn-primary">
            <x-icon name="plus"/> Tambah produk
        </a>
    </div>

    <div class="card">
        <div class="card-head">
            <form method="GET" class="toolbar">
                <label class="search">
                    <x-icon name="search" class="icon icon-sm"/>
                    <span class="visually-hidden">Cari produk</span>
                    <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk">
                </label>

                <select class="select" name="kategori" aria-label="Filter kategori" onchange="this.form.submit()">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) request('kategori') === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select class="select" name="stok" aria-label="Filter stok" onchange="this.form.submit()">
                    <option value="">Semua stok</option>
                    <option value="menipis" @selected(request('stok') === 'menipis')>Stok menipis (3 atau kurang)</option>
                </select>
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="empty">
                <span class="empty-icon"><x-icon name="cake" class="icon-lg"/></span>
                <h3>Belum ada produk</h3>
                <p>Tambahkan produk pertama agar tampil di katalog dan kasir.</p>
                <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah produk</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <span class="thumb-art">
                                            @if ($product->imageUrl())
                                                <img src="{{ $product->imageUrl() }}" alt="" class="thumb">
                                            @else
                                                <x-cake-art :color="$colors[$product->id % count($colors)]" :seed="$product->id"/>
                                            @endif
                                        </span>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <span>{{ $product->is_custom_design ? 'Desain custom cake' : 'Produk outlet' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td class="money">{{ rupiah($product->price) }}</td>
                                <td>
                                    @if ($product->is_custom_design)
                                        <span class="subtle small">Sesuai pesanan</span>
                                    @else
                                        <span class="badge {{ $product->stock === 0 ? 'badge-danger' : ($product->stock <= 3 ? 'badge-warning' : 'badge-success') }}">
                                            {{ $product->stock }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($product->is_active)
                                        <span class="badge badge-success badge-dot">Aktif</span>
                                    @else
                                        <span class="badge badge-dot">Disembunyikan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('produk.edit', $product) }}" class="btn btn-outline btn-sm">
                                            <x-icon name="edit" class="icon-sm"/> Ubah
                                        </a>
                                        <form method="POST"
                                              action="{{ route('produk.destroy', $product) }}"
                                              data-confirm="Hapus {{ $product->name }}?"
                                              data-confirm-text="Produk tidak tampil lagi di katalog dan kasir. Riwayat pesanan tetap aman."
                                              data-confirm-ok="Ya, hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $product->name }}">
                                                <x-icon name="trash" class="icon-sm"/>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-foot row-between">
                <span class="muted small">
                    Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} produk
                </span>
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection