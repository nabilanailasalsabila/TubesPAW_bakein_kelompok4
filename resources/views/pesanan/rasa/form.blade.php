@extends('layouts.dashboard')
@section('title', $flavor->exists ? 'Ubah Rasa' : 'Tambah Rasa')
@section('page_title', 'Rasa Kue')
@section('page_subtitle', $flavor->exists ? 'Ubah '.$flavor->name : 'Tambah rasa baru')

@section('content')
<a href="{{ route('rasa.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar rasa</a>
<form method="POST" action="{{ $flavor->exists ? route('rasa.update', $flavor) : route('rasa.store') }}" class="card form-card">
    @csrf
    @if ($flavor->exists) @method('PUT') @endif
    <div class="card-head"><h2>{{ $flavor->exists ? 'Ubah rasa' : 'Tambah rasa' }}</h2></div>
    <div class="card-body form">
        <div class="grid-2">
            <div class="field @error('name') has-error @enderror">
                <label class="label" for="name">Nama rasa</label>
                <input class="input" id="name" name="name" value="{{ old('name', $flavor->name) }}" required maxlength="80" placeholder="Contoh: Red Velvet">
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('extra_price') has-error @enderror">
                <label class="label" for="extra_price">Tambahan harga</label>
                <div class="input-group"><span class="addon">Rp</span><input class="input" type="number" id="extra_price" name="extra_price" value="{{ old('extra_price', $flavor->extra_price) }}" min="0" step="1000" required inputmode="numeric"></div>
                @error('extra_price')<p class="error">{{ $message }}</p>@else<p class="help">Isi 0 jika tidak ada tambahan biaya.</p>@enderror
            </div>
        </div>
        <div class="field @error('description') has-error @enderror">
            <label class="label" for="description">Deskripsi singkat <span class="opt">(opsional)</span></label>
            <input class="input" id="description" name="description" value="{{ old('description', $flavor->description) }}" maxlength="160" placeholder="Contoh: Lembut dengan cream cheese">
            @error('description')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="grid-2">
            <div class="field @error('color') has-error @enderror">
                <label class="label" for="color">Warna penanda</label>
                <input class="color-input" type="color" id="color" name="color" value="{{ old('color', $flavor->color) }}">
                @error('color')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <span class="label">Status</span>
                <input type="hidden" name="is_active" value="0">
                <label class="check" style="min-height:46px"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $flavor->is_active))> Tampilkan di form pemesanan</label>
            </div>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('rasa.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><x-icon name="check"/> Simpan</button>
    </div>
</form>
@endsection