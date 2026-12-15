{{-- Papan produksi. Pemilik: Nabila Naila Salsabila --}}
@extends('layouts.dashboard')
@section('title', 'Produksi')
@section('page_title', 'Produksi')
@section('page_subtitle', 'Pantau kue yang sedang dibuat dan siap diambil')

@section('content')
<div class="content-head">
    <div>
        <h2>Papan produksi</h2>
        <p>Urut berdasarkan jadwal ambil terdekat. {{ $doneToday }} pesanan selesai hari ini.</p>
    </div>
</div>

<div class="board">
    @foreach ($columns as $status => $label)
        @php $list = $orders->get($status, collect()); @endphp
        <section class="board-col" aria-labelledby="col-{{ $status }}">
            <header class="board-head">
                <h3 id="col-{{ $status }}">{{ $label }}</h3>
                <span class="tab-count">{{ $list->count() }}</span>
            </header>
            @forelse ($list as $order)
                @php
                    $item = $order->items->first();
                    $next = \App\Models\Order::NEXT_PRODUCTION[$status];
                    $soon = $order->pickup_at && $order->pickup_at->isBefore(now()->addDay());
                @endphp
                <article class="board-card {{ $soon ? 'is-urgent' : '' }}">
                    <div class="row-between">
                        <a href="{{ route('admin.pesanan.show', $order) }}" class="code-link">{{ $order->code }}</a>
                        @if ($soon)<span class="badge badge-danger">Segera</span>@endif
                    </div>
                    <strong>{{ $item?->item_name }}</strong>
                    <span class="small muted">{{ $item?->cakeSize?->label() }}, {{ $item?->flavor?->name }}</span>
                    @if ($item?->cake_text)<span class="small">Tulisan: "{{ $item->cake_text }}"</span>@endif
                    <span class="small inline-icon"><x-icon name="clock" class="icon-sm"/> {{ tanggal($order->pickup_at, 'D, j M H.i') }}</span>
                    <form method="POST" action="{{ route('produksi.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" class="btn {{ $next === 'selesai' ? 'btn-success' : 'btn-primary' }} btn-sm btn-block">
                            {{ ['diproses' => 'Mulai buat', 'siap_diambil' => 'Tandai siap diambil', 'selesai' => 'Sudah diambil'][$next] }}
                        </button>
                    </form>
                    @if ($next === 'selesai' && $order->waLink('Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' sudah siap diambil. Terima kasih.'))
                        <a href="{{ $order->waLink('Halo '.$order->customer_name.', pesanan Bake In '.$order->code.' sudah siap diambil. Terima kasih.') }}" class="btn btn-outline btn-sm btn-block" target="_blank" rel="noopener"><x-icon name="chat" class="icon-sm"/> Kabari pelanggan</a>
                    @endif
                </article>
            @empty
                <p class="board-empty">Tidak ada pesanan.</p>
            @endforelse
        </section>
    @endforeach
</div>
@endsection