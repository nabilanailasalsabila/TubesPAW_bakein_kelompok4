
{{-- Halaman bayar pesanan online. Pemilik: Davina Farodisa --}}
@extends('layouts.publik')
@section('title', 'Bayar Pesanan '.$order->code)

@section('content')
@php $item = $order->items->first(); $selected = (int) old('payment_method_id', $methods->first()?->id); @endphp
<section class="page">
    <div class="container">
        <a href="{{ safe_route('pesanan.show', $order) }}" class="back-link"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke detail pesanan</a>
        <div class="page-head">
            <span class="eyebrow">Pembayaran</span>
            <h1 class="display">Selesaikan pembayaran</h1>
            <p class="muted">Bayar sesuai total, lalu unggah bukti agar admin bisa memverifikasi pesananmu.</p>
        </div>

        @if ($order->latestPayment?->status === 'ditolak')
            <div class="alert alert-danger mb-4"><x-icon name="alert"/><div><strong>Bukti sebelumnya ditolak.</strong> {{ $order->latestPayment->note }}</div></div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store', $order) }}" enctype="multipart/form-data" class="pay-layout" data-pay-form novalidate>
            @csrf
            <div class="stack" style="--gap: var(--sp-5)">
                <fieldset class="card card-pad order-step @error('payment_method_id') has-error @enderror">
                    <legend><span class="step-no">1</span> Pilih metode pembayaran</legend>
                    <div class="method-list mt-4">
                        @foreach ($methods as $method)
                            <label class="method-option">
                                <input type="radio" name="payment_method_id" value="{{ $method->id }}" data-method-target="method-{{ $method->id }}" @checked($selected === $method->id) required>
                                <span class="method-body">
                                    <span class="method-icon"><x-icon name="{{ $method->type === 'qris' ? 'qr' : 'card' }}"/></span>
                                    <span><strong>{{ $method->name }}</strong><span class="subtle xsmall">{{ $method->typeLabel() }}</span></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method_id')<p class="error">{{ $message }}</p>@enderror

                    @foreach ($methods as $method)
                        <div class="method-detail {{ $selected === $method->id ? '' : 'hidden' }}" id="method-{{ $method->id }}">
                            @if ($method->type === 'qris')
                                <div class="qris-box">
                                    @if ($method->qrisUrl())
                                        <img src="{{ $method->qrisUrl() }}" alt="Kode QRIS {{ $method->name }}" class="qris-image" width="240" height="240">
                                    @endif
                                    <div class="stack" style="--gap: var(--sp-2)">
                                        <strong>Pindai kode QRIS ini</strong>
                                        <p class="small muted">Buka aplikasi m-banking atau dompet digital, pindai kode, lalu masukkan nominal tepat <strong>{{ rupiah($order->total) }}</strong>.</p>
                                        <p class="small muted">Atas nama Bake In Purwokerto.</p>
                                    </div>
                                </div>
                            @else
                                <div class="bank-box">
                                    <span class="subtle xsmall">{{ $method->bank_name }} atas nama {{ $method->account_name }}</span>
                                    <div class="row-between">
                                        <strong class="account-no">{{ $method->account_number }}</strong>
                                        <button type="button" class="btn btn-outline btn-sm" data-copy="{{ $method->account_number }}"><x-icon name="copy" class="icon-sm"/> Salin</button>
                                    </div>
                                    <p class="small muted">Transfer tepat <strong>{{ rupiah($order->total) }}</strong> agar verifikasi lebih cepat.</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </fieldset>

                <fieldset class="card card-pad order-step form @error('proof_image') has-error @enderror">
                    <legend><span class="step-no">2</span> Unggah bukti pembayaran</legend>
                    <label class="upload-drop" for="proof_image">
                        <img id="proof-preview" alt="Pratinjau bukti bayar" class="file-preview hidden">
                        <span class="upload-hint" data-upload-hint><x-icon name="upload" class="icon-lg"/><strong>Pilih foto bukti bayar</strong><span class="subtle xsmall">JPG, PNG, atau WEBP, maksimal 2 MB</span></span>
                    </label>
                    <input class="visually-hidden" type="file" id="proof_image" name="proof_image" accept="image/jpeg,image/png,image/webp" data-preview="proof-preview" required>
                    @error('proof_image')<p class="error">{{ $message }}</p>@enderror
                </fieldset>
            </div>

            <aside class="order-summary card">
                <div class="card-pad stack" style="--gap: var(--sp-4)">
                    <h2 class="h4">Pesanan {{ $order->code }}</h2>
                    <dl class="summary-list">
                        <div><dt>Kue</dt><dd>{{ $item?->item_name }}</dd></div>
                        <div><dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd></div>
                        <div><dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd></div>
                        <div><dt>Diambil</dt><dd>{{ tanggal($order->pickup_at, 'j M Y, H.i') }}</dd></div>
                    </dl>
                    <div class="summary-total"><span>Total bayar</span><strong>{{ rupiah($order->total) }}</strong></div>
                    <button type="submit" class="btn btn-amber btn-lg btn-block"><x-icon name="upload"/> Kirim bukti bayar</button>
                    <p class="help text-center">Admin memverifikasi maksimal 1 x 24 jam.</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/upload-bukti.js') }}" defer></script>
@endpush
