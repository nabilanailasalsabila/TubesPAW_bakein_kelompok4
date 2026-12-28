@extends('layouts.dashboard')
@section('title', $size->exists ? 'Ubah Ukuran' : 'Tambah Ukuran')
@section('page_title', 'Ukuran Kue')
@section('page_subtitle', $size->exists ? 'Ubah ukuran '.$size->diameter_cm.' cm' : 'Tambah ukuran baru')

@section('content')
<a href="{{ route('ukuran.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar ukuran</a>
<form method="POST" action="{{ $size->exists ? route('ukuran.update', $size) : route('ukuran.store') }}" class="card form-card">
    @csrf
    @if ($size->exists) @method('PUT') @endif
    <div class="card-head"><h2>{{ $size->exists ? 'Ubah ukuran' : 'Tambah ukuran' }}</h2></div>
    <div class="card-body form">
        <div class="grid-3">
            <div class="field @error('diameter_cm') has-error @enderror">
                <label class="label" for="diameter_cm">Diameter (cm)</label>
                <input class="input" type="number" id="diameter_cm" name="diameter_cm" value="{{ old('diameter_cm', $size->diameter_cm) }}" min="10" max="60" required inputmode="numeric">
                @error('diameter_cm')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('portions') has-error @enderror">
                <label class="label" for="portions">Jumlah porsi</label>
                <input class="input" type="number" id="portions" name="portions" value="{{ old('portions', $size->portions) }}" min="1" max="200" required inputmode="numeric">
                @error('portions')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('price') has-error @enderror">
                <label class="label" for="price">Harga dasar</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="price" name="price" value="{{ old('price', $size->price) }}" min="10000" step="5000" required inputmode="numeric"></div>
                @error('price')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid-2">
            <div class="field">
                <input type="hidden" name="is_popular" value="0">
                <label class="check"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $size->is_popular))> Tandai sebagai paling laris</label>
            </div>
            <div class="field">
                <input type="hidden" name="is_active" value="0">
                <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $size->is_active))> Tampilkan di form pemesanan</label>
            </div>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('ukuran.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
    </div>
</form>
@endsection