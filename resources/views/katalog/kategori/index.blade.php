@extends('layouts.dashboard')

@section('title', 'Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', 'Pengelompokan produk di katalog')

@section('content')
    <div class="content-head">
        <div>
            <h2>Daftar kategori</h2>
            <p>Kategori dipakai untuk filter katalog dan kasir.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">
            <x-icon name="plus"/> Tambah kategori
        </a>
    </div>

    <div class="card">
        @if ($categories->isEmpty())
            <div class="empty">
                <span class="empty-icon"><x-icon name="tag" class="icon-lg"/></span>
                <h3>Belum ada kategori</h3>
                <p>Buat kategori pertama untuk mengelompokkan produk.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Jumlah produk</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>
                                    <strong>{{ $category->name }}</strong><br>
                                    <span class="xsmall subtle">/{{ $category->slug }}</span>
                                </td>
                                <td class="muted">{{ $category->description ?: '-' }}</td>
                                <td><span class="badge">{{ $category->products_count }} produk</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('kategori.edit', $category) }}" class="btn btn-outline btn-sm">
                                            <x-icon name="edit" class="icon-sm"/> Ubah
                                        </a>
                                        <form method="POST"
                                              action="{{ route('kategori.destroy', $category) }}"
                                              data-confirm="Hapus kategori {{ $category->name }}?"
                                              data-confirm-ok="Ya, hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm" aria-label="Hapus {{ $category->name }}">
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
            <div class="card-foot">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection