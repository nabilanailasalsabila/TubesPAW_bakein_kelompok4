@extends('layouts.dashboard')

@section('title', 'Ubah Produk')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Ubah '.$product->name)

@section('content')
    <a href="{{ route('produk.index') }}" class="back-link">
        <x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar produk
    </a>

    <form method="POST" action="{{ route('produk.update', $product) }}" enctype="multipart/form-data" class="card form-card">
        @csrf
        @method('PUT')

        <div class="card-head">
            <h2>Ubah produk</h2>
            <a href="{{ route('katalog.show', $product) }}" class="btn btn-ghost btn-sm" target="_blank">
                <x-icon name="eye" class="icon-sm"/> Lihat di katalog
            </a>
        </div>

        @include('katalog.produk._form')

        <div class="card-foot form-actions">
            <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan perubahan</button>
        </div>
    </form>
@endsection