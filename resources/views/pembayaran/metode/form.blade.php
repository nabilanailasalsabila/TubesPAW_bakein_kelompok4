
{{-- Form tambah/ubah metode pembayaran. Pemilik: Davina Farodisa --}}
@extends('layouts.dashboard')
@php $editing = $method->exists; @endphp
@section('title', $editing ? 'Ubah Metode' : 'Tambah Metode')
@section('page_title', $editing ? 'Ubah '.$method->name : 'Tambah Metode Pembayaran')
@section('page_subtitle', 'Metode Pembayaran')

@section('content')
<a href="{{ route('metode-bayar.index') }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar metode</a>
<form method="POST" action="{{ $editing ? route('metode-bayar.update', $method) : route('metode-bayar.store') }}" enctype="multipart/form-data" class="card" data-method-form novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="card-body form">
        <div class="grid-2">
            <div class="field @error('name') has-error @enderror">
                <label class="label" for="name">Nama metode</label>
                <input class="input" id="name" name="name" value="{{ old('name', $method->name) }}" required maxlength="60" placeholder="Contoh: Transfer BRI">
                @error('name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('type') has-error @enderror">
                <label class="label" for="type">Jenis</label>
                <select class="select" id="type" name="type" required data-type-select>
                    @foreach (\App\Models\PaymentMethod::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected(old('type', $method->type) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid-3" data-show-for="transfer">
            <div class="field @error('bank_name') has-error @enderror">
                <label class="label" for="bank_name">Nama bank</label>
                <input class="input" id="bank_name" name="bank_name" value="{{ old('bank_name', $method->bank_name) }}" maxlength="40" placeholder="BCA">
                @error('bank_name')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('account_number') has-error @enderror">
                <label class="label" for="account_number">Nomor rekening</label>
                <input class="input" id="account_number" name="account_number" value="{{ old('account_number', $method->account_number) }}" inputmode="numeric" maxlength="24" placeholder="1234567890">
                @error('account_number')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field @error('account_name') has-error @enderror">
                <label class="label" for="account_name">Atas nama</label>
                <input class="input" id="account_name" name="account_name" value="{{ old('account_name', $method->account_name) }}" maxlength="80" placeholder="Bake In Purwokerto">
                @error('account_name')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="field @error('qris_image') has-error @enderror" data-show-for="qris">
            <label class="label" for="qris_image">Gambar QRIS <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
            <div class="image-field">
                <img id="qris-preview" src="{{ $method->qrisUrl() }}" alt="Pratinjau QRIS" class="file-preview qris-preview {{ $method->qrisUrl() ? '' : 'hidden' }}">
                <input class="input" type="file" id="qris_image" name="qris_image" accept="image/jpeg,image/png,image/webp" data-preview="qris-preview" style="max-width:360px">
            </div>
            @error('qris_image')<p class="error">{{ $message }}</p>@else<p class="help">Gambar ini yang dipindai pelanggan di halaman bayar dan di kasir.</p>@enderror
        </div>

        <div class="field @error('for_online') has-error @enderror">
            <span class="label">Dipakai di</span>
            <div class="row" style="gap: var(--sp-5); flex-wrap: wrap">
                <input type="hidden" name="for_online" value="0">
                <label class="check"><input type="checkbox" name="for_online" value="1" @checked(old('for_online', $method->for_online))> Pesanan online</label>
                <input type="hidden" name="for_pos" value="0">
                <label class="check"><input type="checkbox" name="for_pos" value="1" @checked(old('for_pos', $method->for_pos))> Kasir POS</label>
            </div>
            @error('for_online')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <input type="hidden" name="is_active" value="0">
            <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $method->is_active))> Aktifkan metode ini</label>
        </div>
    </div>
    <div class="card-foot form-actions">
        <a href="{{ route('metode-bayar.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan perubahan' : 'Simpan metode' }}</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        var select = document.querySelector('[data-type-select]');
        var sync = function () {
            document.querySelectorAll('[data-show-for]').forEach(function (el) {
                el.classList.toggle('hidden', el.dataset.showFor !== select.value);
            });
        };
        select.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
