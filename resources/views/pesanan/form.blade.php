{{-- Form pesan custom cake (tambah dan ubah). Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@php $editing = $order->exists; @endphp
@section('title', $editing ? 'Ubah Pesanan '.$order->code : 'Pesan Custom Cake')

@section('content')
<section class="page">
    <div class="container">
        @if ($editing)
            <a href="{{ route('pesanan.show', $order) }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke detail pesanan</a>
        @endif
        <div class="page-head">
            <span class="eyebrow">{{ $editing ? 'Pesanan '.$order->code : 'Custom cake' }}</span>
            <h1 class="display">{{ $editing ? 'Ubah detail pesanan' : 'Buat kue versimu' }}</h1>
            <p class="muted">Pilih rasa dan ukuran, tulis ucapan, lalu tentukan jadwal ambil. Harga dihitung otomatis.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div>Ada {{ $errors->count() }} isian yang perlu diperbaiki. Cek kembali bagian yang ditandai merah.</div></div>
        @endif

        <form method="POST" action="{{ $editing ? route('pesanan.update', $order) : route('pesan.store') }}" enctype="multipart/form-data" class="order-layout" data-order-form novalidate>
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="stack" style="--gap: var(--sp-5)">
                {{-- 1. Desain --}}
                <fieldset class="card card-pad order-step">
                    <legend><span class="step-no">1</span> Desain dasar <span class="opt">(opsional)</span></legend>
                    <p class="help">Pilih desain dari katalog atau biarkan "Desain bebas" lalu jelaskan di catatan dekorasi.</p>
                    @php $selectedProduct = old('product_id', $item?->product_id ?? $selectedDesign?->id); @endphp
                    <div class="choice-grid choice-grid-4 mt-4">
                        <label class="choice">
                            <input type="radio" name="product_id" value="" @checked(! $selectedProduct)>
                            <span class="choice-body"><x-icon name="sparkle"/><strong>Desain bebas</strong><span class="subtle xsmall">Sesuai catatanmu</span></span>
                        </label>
                        @foreach ($designs as $design)
                            <label class="choice">
                                <input type="radio" name="product_id" value="{{ $design->id }}" @checked((int) $selectedProduct === $design->id)>
                                <span class="choice-body">
                                    <span class="choice-art">@if ($design->imageUrl())<img src="{{ $design->imageUrl() }}" alt="">@else<x-cake-art :color="['#e8a0b4', '#6b3b26', '#9aa77c', '#f3d9a4', '#b4372b'][$design->id % 5]" :seed="$design->id"/>@endif</span>
                                    <strong>{{ $design->name }}</strong>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('product_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                {{-- 2. Rasa dan ukuran --}}
                <fieldset class="card card-pad order-step @error('flavor_id') has-error @enderror">
                    <legend><span class="step-no">2</span> Pilih rasa</legend>
                    <div class="choice-grid mt-4">
                        @foreach ($flavors as $flavor)
                            <label class="choice">
                                <input type="radio" name="flavor_id" value="{{ $flavor->id }}" data-price="{{ $flavor->extra_price }}" data-label="{{ $flavor->name }}" required @checked((int) old('flavor_id', $item?->flavor_id) === $flavor->id)>
                                <span class="choice-body">
                                    <span class="swatch" style="background: {{ $flavor->color }}"></span>
                                    <strong>{{ $flavor->name }}</strong>
                                    <span class="subtle xsmall">{{ $flavor->extra_price ? '+'.rupiah($flavor->extra_price) : 'Tanpa biaya tambahan' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('flavor_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                <fieldset class="card card-pad order-step @error('cake_size_id') has-error @enderror">
                    <legend><span class="step-no">3</span> Pilih ukuran</legend>
                    <div class="choice-grid choice-grid-3 mt-4">
                        @foreach ($sizes as $size)
                            <label class="choice">
                                <input type="radio" name="cake_size_id" value="{{ $size->id }}" data-price="{{ $size->price }}" data-label="{{ $size->diameter_cm }} cm, {{ $size->portions }} porsi" required @checked((int) old('cake_size_id', $item?->cake_size_id) === $size->id)>
                                <span class="choice-body">
                                    @if ($size->is_popular)<span class="badge badge-amber choice-flag">Favorit</span>@endif
                                    <strong class="size-big">{{ $size->diameter_cm }} cm</strong>
                                    <span class="subtle xsmall">{{ $size->portions }} porsi</span>
                                    <span class="money">{{ rupiah($size->price) }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('cake_size_id')<p class="error">{{ $message }}</p>@enderror
                </fieldset>

                {{-- 4. Ucapan dan dekorasi --}}
                <fieldset class="card card-pad order-step form">
                    <legend><span class="step-no">4</span> Ucapan dan dekorasi</legend>
                    <div class="field @error('cake_text') has-error @enderror">
                        <label class="label" for="cake_text">Tulisan di atas kue <span class="opt">(opsional, maks. 40 karakter)</span></label>
                        <input class="input" id="cake_text" name="cake_text" maxlength="40" value="{{ old('cake_text', $item?->cake_text) }}" placeholder="Contoh: Selamat Ulang Tahun Nadia" data-counter="cake-text-count">
                        <p class="help"><span id="cake-text-count">0</span>/40 karakter</p>
                        @error('cake_text')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('decoration_notes') has-error @enderror">
                        <label class="label" for="decoration_notes">Catatan dekorasi <span class="opt">(opsional)</span></label>
                        <textarea class="textarea" id="decoration_notes" name="decoration_notes" maxlength="500" placeholder="Contoh: warna dominan pink pastel, tambahkan buah stroberi di pinggir">{{ old('decoration_notes', $item?->decoration_notes) }}</textarea>
                        @error('decoration_notes')<p class="error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field @error('reference_image') has-error @enderror">
                        <label class="label" for="reference_image">Gambar referensi <span class="opt">(JPG, PNG, atau WEBP, maks. 2 MB)</span></label>
                        <div class="image-field">
                            <img id="reference-preview" src="{{ $item?->referenceUrl() }}" alt="Pratinjau gambar referensi" class="file-preview {{ $item?->referenceUrl() ? '' : 'hidden' }}">
                            <input class="input" type="file" id="reference_image" name="reference_image" accept="image/jpeg,image/png,image/webp" data-preview="reference-preview">
                        </div>
                        @if ($item?->reference_image)
                            <label class="check mt-2"><input type="checkbox" name="remove_reference" value="1"> Hapus gambar referensi saat ini</label>
                        @endif
                        @error('reference_image')<p class="error">{{ $message }}</p>@enderror
                    </div>
                </fieldset>

                {{-- 5. Jadwal dan data pemesan --}}
                <fieldset class="card card-pad order-step form">
                    <legend><span class="step-no">5</span> Jadwal ambil dan data pemesan</legend>
                    <div class="grid-2">
                        <div class="field @error('pickup_date') has-error @enderror">
                            <label class="label" for="pickup_date">Tanggal ambil</label>
                            <input class="input" type="date" id="pickup_date" name="pickup_date" min="{{ $minDate }}" max="{{ $maxDate }}" value="{{ old('pickup_date', $order->pickup_at?->toDateString()) }}" required>
                            @error('pickup_date')<p class="error">{{ $message }}</p>@else<p class="help">Paling cepat {{ tanggal($minDate, 'j F Y') }}.</p>@enderror
                        </div>
                        <div class="field @error('pickup_time') has-error @enderror">
                            <label class="label" for="pickup_time">Jam ambil</label>
                            <input class="input" type="time" id="pickup_time" name="pickup_time" min="08:00" max="21:00" step="900" value="{{ old('pickup_time', $order->pickup_at?->format('H:i') ?? '10:00') }}" required>
                            @error('pickup_time')<p class="error">{{ $message }}</p>@else<p class="help">Toko buka pukul 08.00 sampai 21.00.</p>@enderror
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="field @error('customer_name') has-error @enderror">
                            <label class="label" for="customer_name">Nama pemesan</label>
                            <input class="input" id="customer_name" name="customer_name" autocomplete="name" value="{{ old('customer_name', $order->customer_name) }}" required minlength="3" maxlength="100" data-person-name>
                            @error('customer_name')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field @error('customer_phone') has-error @enderror">
                            <label class="label" for="customer_phone">Nomor WhatsApp</label>
                            <input class="input" type="tel" id="customer_phone" name="customer_phone" autocomplete="tel" inputmode="tel" value="{{ old('customer_phone', $order->customer_phone) }}" required placeholder="08xxxxxxxxxx">
                            @error('customer_phone')<p class="error">{{ $message }}</p>@else<p class="help">Dipakai untuk konfirmasi dan lacak pesanan.</p>@enderror
                        </div>
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan harga --}}
            <aside class="order-summary card">
                <div class="card-pad stack" style="--gap: var(--sp-4)">
                    <h2 class="h4">Ringkasan pesanan</h2>
                    <dl class="summary-list">
                        <div><dt>Ukuran</dt><dd data-summary="size">Belum dipilih</dd></div>
                        <div><dt>Harga ukuran</dt><dd data-summary="size-price">Rp0</dd></div>
                        <div><dt>Rasa</dt><dd data-summary="flavor">Belum dipilih</dd></div>
                        <div><dt>Tambahan rasa</dt><dd data-summary="flavor-price">Rp0</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total</span><strong data-summary="total">Rp0</strong></div>
                    <button type="submit" class="btn btn-amber btn-lg btn-block">{{ $editing ? 'Simpan perubahan' : 'Buat pesanan' }}</button>
                    <p class="help text-center">{{ $editing ? 'Perubahan hanya bisa dilakukan sebelum pembayaran.' : 'Setelah ini kamu diarahkan ke halaman pembayaran.' }}</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/pesanan.js') }}" defer></script>
@endpush