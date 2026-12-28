{{-- Struk pembayaran siap cetak. Pemilik: Davina Farodisa --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $order->code }} | Bake In</title>
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pembayaran.css') }}">
</head>
<body class="struk-page">
    @php $payment = $order->payments->last(); @endphp
    <main class="receipt">
        <header class="receipt-head">
            <strong class="receipt-brand">Bake In</strong>
            <span>Jl. Jend. Sudirman No. 21, Purwokerto</span>
            <span>WhatsApp 0812 2600 2100</span>
        </header>
        <div class="receipt-meta">
            <div><span>No.</span><strong>{{ $order->code }}</strong></div>
            <div><span>Tanggal</span><span>{{ tanggal($order->created_at, 'd/m/Y H:i') }}</span></div>
            <div><span>Kanal</span><span>{{ $order->channel === 'pos' ? 'Kasir POS' : 'Pesanan online' }}</span></div>
            @if ($order->cashier)<div><span>Kasir</span><span>{{ $order->cashier->name }}</span></div>@endif
            <div><span>Pelanggan</span><span>{{ $order->customer_name }}</span></div>
            @if ($order->pickup_at)<div><span>Ambil</span><span>{{ tanggal($order->pickup_at, 'd/m/Y H:i') }}</span></div>@endif
        </div>
        <ul class="receipt-items">
            @foreach ($order->items as $item)
                <li>
                    <div class="row-between"><span>{{ $item->item_name }}</span><span>{{ rupiah($item->subtotal) }}</span></div>
                    <span class="receipt-sub">{{ $item->qty }} x {{ rupiah($item->unit_price) }}@if ($item->cakeSize), {{ $item->cakeSize->label() }}@endif @if ($item->flavor), {{ $item->flavor->name }}@endif</span>
                </li>
            @endforeach
        </ul>
        <div class="receipt-total">
            <div><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
            @if ($order->discount)<div><span>Diskon</span><span>{{ rupiah($order->discount) }}</span></div>@endif
            @if ($order->tax)<div><span>Pajak 10%</span><span>{{ rupiah($order->tax) }}</span></div>@endif
            <div class="grand"><span>Total</span><span>{{ rupiah($order->total) }}</span></div>
            @if ($payment)
                <div><span>{{ $payment->method?->name }}</span><span>{{ rupiah($payment->cash_received ?? $payment->amount) }}</span></div>
                @if ($payment->change_amount)<div><span>Kembalian</span><span>{{ rupiah($payment->change_amount) }}</span></div>@endif
            @endif
        </div>
        <p class="receipt-foot">Terima kasih sudah berbelanja di Bake In.<br>Simpan struk ini sebagai bukti pembayaran.</p>
    </main>
    <div class="receipt-actions no-print">
        <button type="button" class="btn btn-primary" data-print><x-icon name="printer"/> Cetak struk</button>
        <a href="{{ auth()->user()->isInternal() ? route('kasir.index') : safe_route('pesanan.show', $order) }}" class="btn btn-outline">Kembali</a>
    </div>
    <script>
        document.querySelector('[data-print]').addEventListener('click', function () { window.print(); });
    </script>
</body>
</html>