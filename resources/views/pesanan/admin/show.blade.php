{{-- Detail dan approval pesanan. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Pesanan '.$order->code)
@section('page_title', 'Pesanan '.$order->code)
@section('page_subtitle', 'Dibuat '.tanggal($order->created_at))

@section('content')
@php
    $item = $order->items->first();
    $payment = $order->payments->first();
    $waText = 'Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' saat ini berstatus "'.$order->statusLabel().'". Terima kasih.';
@endphp
<div class="row-between mb-4">
    <a href="{{ route('admin.pesanan.index', ['status' => $order->status]) }}" class="back-link" style="margin:0"><x-icon name="arrow-left" class="icon-sm"/> Kembali ke daftar pesanan</a>
    <div class="row">
        @if ($order->waLink($waText))
            <a href="{{ $order->waLink($waText) }}" class="btn btn-outline" target="_blank" rel="noopener"><x-icon name="chat"/> Hubungi via WA</a>
        @endif
        @if (auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('admin.pesanan.destroy', $order) }}" data-confirm="Hapus pesanan {{ $order->code }}?" data-confirm-text="Pesanan disembunyikan dari daftar dan laporan." data-confirm-ok="Ya, hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-ghost" aria-label="Hapus pesanan"><x-icon name="trash"/></button>
            </form>
        @endif
    </div>
</div>

<div class="detail-grid">
    <div class="stack" style="--gap: var(--sp-5)">
        <div class="card card-pad">
            <div class="row-between mb-4">
                <h2 class="h4">Detail kue</h2>
                @include('partials.status-badge', ['status' => $order->status])
            </div>
            <dl class="kv">
                <dt>Desain</dt><dd>{{ $item?->item_name }}</dd>
                <dt>Ukuran</dt><dd>{{ $item?->cakeSize?->label() }}</dd>
                <dt>Rasa</dt><dd>{{ $item?->flavor?->name }}</dd>
                <dt>Tulisan</dt><dd>{{ $item?->cake_text ?: 'Tanpa tulisan' }}</dd>
                <dt>Catatan</dt><dd>{{ $item?->decoration_notes ?: 'Tidak ada catatan' }}</dd>
                <dt>Jadwal ambil</dt><dd><strong>{{ tanggal($order->pickup_at, 'l, j F Y, H:i') }}</strong></dd>
                <dt>Pemesan</dt><dd>{{ $order->customer_name }}, {{ $order->customer_phone }}</dd>
                <dt>Akun</dt><dd>{{ $order->user?->email ?? 'Tidak terhubung' }}</dd>
            </dl>
            @if ($item?->referenceUrl())
                <p class="label mt-4">Gambar referensi</p>
                <a href="{{ $item->referenceUrl() }}" target="_blank" rel="noopener"><img src="{{ $item->referenceUrl() }}" alt="Gambar referensi kue" class="ref-image mt-2"></a>
            @endif
        </div>

        <div class="card card-pad">
            <h2 class="h4 mb-4">Riwayat status</h2>
            <ol class="log-list">
                @foreach ($order->statusLogs as $log)
                    <li>
                        <span class="log-dot"></span>
                        <div>
                            <strong>{{ $log->toLabel() }}</strong>
                            <span class="subtle xsmall">{{ tanggal($log->created_at) }} oleh {{ $log->changer?->name ?? 'Sistem' }}</span>
                            @if ($log->note)<p class="small muted">{{ $log->note }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>

    <aside class="stack" style="--gap: var(--sp-5)">
        <div class="card card-pad stack" style="--gap: var(--sp-3)">
            <h2 class="h4">Pembayaran</h2>
            <div class="summary-total"><span>Total</span><strong>{{ rupiah($order->total) }}</strong></div>
            @forelse ($order->payments as $pay)
                <div class="pay-item {{ $loop->first ? '' : 'is-old' }}">
                    <div class="row-between">
                        <strong>{{ $pay->method?->name }}</strong>
                        <span class="badge {{ ['menunggu' => 'badge-warning', 'terverifikasi' => 'badge-success', 'ditolak' => 'badge-danger'][$pay->status] ?? '' }}">{{ $pay->statusLabel() }}</span>
                    </div>
                    <span class="subtle xsmall">Diunggah {{ tanggal($pay->created_at) }}</span>
                    @if ($pay->proofUrl())
                        <a href="{{ $pay->proofUrl() }}" target="_blank" rel="noopener"><img src="{{ $pay->proofUrl() }}" alt="Bukti pembayaran {{ $order->code }}" class="proof-image"></a>
                    @endif
                    @if ($pay->note)<p class="small text-danger">Alasan: {{ $pay->note }}</p>@endif
                    @if ($pay->verifier)<p class="subtle xsmall">Diperiksa oleh {{ $pay->verifier->name }}</p>@endif
                </div>
            @empty
                <p class="muted small">Pelanggan belum mengunggah bukti pembayaran.</p>
            @endforelse

            @can('approve', $order)
                <form method="POST" action="{{ route('admin.pesanan.approve', $order) }}" data-confirm="Setujui pesanan {{ $order->code }}?" data-confirm-text="Pastikan nominal di bukti transfer sudah sesuai {{ rupiah($order->total) }}." data-confirm-ok="Ya, setujui" data-confirm-tone="success">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success btn-block"><x-icon name="check-circle"/> Setujui pesanan</button>
                </form>
                <button type="button" class="btn btn-outline btn-block text-danger" data-open-modal="reject-modal"><x-icon name="x"/> Tolak pembayaran</button>
            @endcan
        </div>

        @if (isset(\App\Models\Order::NEXT_PRODUCTION[$order->status]))
            <div class="card card-pad stack" style="--gap: var(--sp-3)">
                <h2 class="h4">Produksi</h2>
                <p class="muted small">Tahap berikutnya: <strong>{{ \App\Models\Order::STATUSES[\App\Models\Order::NEXT_PRODUCTION[$order->status]] }}</strong></p>
                <form method="POST" action="{{ route('produksi.update', $order) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ \App\Models\Order::NEXT_PRODUCTION[$order->status] }}">
                    <button type="submit" class="btn btn-primary btn-block"><x-icon name="arrow-right"/> Pindahkan ke {{ \App\Models\Order::STATUSES[\App\Models\Order::NEXT_PRODUCTION[$order->status]] }}</button>
                </form>
            </div>
        @endif
    </aside>
</div>

@can('approve', $order)
<div class="modal-backdrop {{ $errors->has('note') ? 'is-open' : '' }}" id="reject-modal" role="dialog" aria-modal="true" aria-labelledby="reject-title">
    <form method="POST" action="{{ route('admin.pesanan.reject', $order) }}" class="modal form">
        @csrf
        @method('PATCH')
        <div class="modal-icon is-danger"><x-icon name="alert" class="icon-lg"/></div>
        <h3 id="reject-title">Tolak pembayaran {{ $order->code }}?</h3>
        <p class="muted">Pesanan kembali ke status Menunggu Pembayaran dan pelanggan diminta mengunggah ulang bukti.</p>
        <div class="field @error('note') has-error @enderror">
            <label class="label" for="note">Alasan penolakan</label>
            <textarea class="textarea" id="note" name="note" required minlength="5" maxlength="255" placeholder="Contoh: Nominal transfer kurang Rp20.000">{{ old('note') }}</textarea>
            @error('note')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" data-close-modal>Batal</button>
            <button type="submit" class="btn btn-danger">Tolak pembayaran</button>
        </div>
    </form>
</div>
@endcan
@endsection