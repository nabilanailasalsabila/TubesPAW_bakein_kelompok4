@extends('layouts.dashboard')

@section('title', 'Tambah Produk')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Tambah produk baru')

@section('content')
    <a href="{{ route('produk.index') }}" class="back-link">
        <x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar produk
    </a>

    <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data" class="card form-card">
        @csrf
        <div class="card-head"><h2>Tambah produk</h2></div>

        @include('katalog.produk._form')

        <div class="card-foot form-actions">
            <a href="{{ route('produk.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan produk</button>
        </div>
    </form>
@endsection