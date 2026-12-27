@extends('layouts.publik')

@section('title', 'Katalog Kue')

@section('content')
    <section class="page">
        <div class="container">
            <div class="page-head">
                <p class="eyebrow">Katalog Bake In</p>
                <h1>Pilih kue favoritmu</h1>
                <p>Desain custom cake bisa diatur rasa dan ukurannya. Produk outlet bisa dibeli langsung di toko.</p>
            </div>

            <div class="catalog-tools">
                <div class="chips" role="list">
                    <a href="{{ route('katalog.index', request()->only('q')) }}"
                       class="chip {{ request('kategori') ? '' : 'is-active' }}">Semua</a>

                    @foreach ($categories as $category)
                        <a href="{{ route('katalog.index', ['kategori' => $category->slug] + request()->only('q')) }}"
                           class="chip {{ request('kategori') === $category->slug ? 'is-active' : '' }}">
                            {{ $category->name }}<small>{{ $category->products_count }}</small>
                        </a>
                    @endforeach
                </div>

                <form method="GET" class="search" role="search">
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <x-icon name="search" class="icon icon-sm"/>
                    <label for="q" class="visually-hidden">Cari kue</label>
                    <input class="input" type="search" id="q" name="q"
                           value="{{ request('q') }}" placeholder="Cari nama kue">
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="card empty">
                    <span class="empty-icon"><x-icon name="search" class="icon-lg"/></span>
                    <h3>Kue tidak ditemukan</h3>
                    <p>
                        Kami belum punya kue dengan kata kunci "{{ request('q') }}".
                        Coba kata lain atau pesan custom cake sesuai keinginanmu.
                    </p>
                    <a href="{{ safe_route('pesan.create') }}" class="btn btn-amber">Pesan custom cake</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        @include('katalog._card', ['product' => $product])
                    @endforeach
                </div>

                <div class="row-between mt-8">
                    <span class="muted small">
                        Menampilkan {{ $products->firstItem() }} sampai {{ $products->lastItem() }} dari {{ $products->total() }} produk
                    </span>
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection