{{-- Halaman publik lacak pesanan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.publik')
@section('title', 'Lacak Pesanan')

@section('content')
<section class="page">
    <div class="container narrow">
        <div class="page-head text-center">
            <span class="eyebrow">Lacak pesanan</span>
            <h1 class="display">Sudah sampai mana kuemu?</h1>
            <p class="muted">Masukkan kode pesanan dan nomor WhatsApp yang dipakai saat memesan.</p>
        </div>

        <form method="GET" action="{{ route('lacak.search') }}" class="card card-pad form lacak-form" novalidate>
            <div class="grid-2">
                <div class="field @error('code') has-error @enderror">
                    <label class="label" for="code">Kode pesanan</label>
                    <input class="input" id="code" name="code" value="{{ old('code', request('code')) }}" required placeholder="Contoh: BKI-0001" autocomplete="off" style="text-transform: uppercase">
                    @error('code')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field @error('phone') has-error @enderror">
                    <label class="label" for="phone">Nomor WhatsApp</label>
                    <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', request('phone')) }}" required placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="tel">
                    @error('phone')<p class="error">{{ $message }}</p>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-amber btn-block"><x-icon name="search"/> Lacak pesanan</button>
        </form>

        @if (! empty($notFound))
            <div class="card empty mt-6">
                <span class="empty-icon"><x-icon name="search" class="icon-lg"/></span>
                <h3>Pesanan tidak ditemukan</h3>
                <p>Pastikan kode dan nomor WhatsApp sama persis dengan yang tertera di pesananmu.</p>
            </div>
        @endif

        @if ($order)
            <div class="card card-pad mt-6 stack" style="--gap: var(--sp-5)">
                <div class="row-between">
                    <div>
                        <span class="subtle xsmall">Kode pesanan</span>
                        <h2 class="h3">{{ $order->code }}</h2>
                    </div>
                    @include('partials.status-badge', ['status' => $order->status])
                </div>
                <dl class="kv">
                    <dt>Pesanan</dt><dd>{{ $order->items->first()?->item_name }}</dd>
                    <dt>Jadwal ambil</dt><dd>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</dd>
                </dl>
                @include('pesanan._timeline')
                <p class="help">Butuh bantuan? Tunjukkan kode pesanan ini ke kasir atau hubungi kami lewat WhatsApp.</p>
            </div>
        @endif
    </div>
</section>
@endsection