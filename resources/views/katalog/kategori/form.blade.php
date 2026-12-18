@extends('layouts.dashboard')

@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('page_title', 'Kategori')
@section('page_subtitle', $category->exists ? 'Ubah '.$category->name : 'Tambah kategori baru')

@section('content')
    <a href="{{ route('kategori.index') }}" class="back-link">
        <x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar kategori
    </a>

    <form method="POST"
          action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}"
          class="card form-card">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="card-head">
            <h2>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h2>
        </div>

        <div class="card-body form">
            <div class="field @error('name') has-error @enderror">
                <label class="label" for="name">Nama kategori</label>
                <input class="input" id="name" name="name"
                       value="{{ old('name', $category->name) }}"
                       required maxlength="80" placeholder="Contoh: Roti & Pastry">
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>

            <div class="field @error('description') has-error @enderror">
                <label class="label" for="description">Deskripsi <span class="opt">(opsional)</span></label>
                <textarea class="textarea" id="description" name="description" maxlength="255">{{ old('description', $category->description) }}</textarea>
                @error('description')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="card-foot form-actions">
            <a href="{{ route('kategori.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
        </div>
    </form>
@endsection