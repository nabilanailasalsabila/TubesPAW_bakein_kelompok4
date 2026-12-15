{{-- Timeline status pesanan dari tabel status_logs. Pemilik: Nabila Naila Salsabila --}}
@php
    $reached = $order->statusLogs->pluck('created_at', 'to_status');
    $currentIndex = array_search($order->status, \App\Models\Order::TIMELINE, true);
@endphp
@if ($order->status === 'dibatalkan')
    <div class="alert alert-danger"><x-icon name="x"/><div>Pesanan ini dibatalkan pada {{ tanggal($order->updated_at) }}.</div></div>
@else
    <ol class="timeline">
        @foreach (\App\Models\Order::TIMELINE as $index => $step)
            @php $state = $index < $currentIndex ? 'is-done' : ($index === $currentIndex ? 'is-current' : ''); @endphp
            <li class="{{ $state }}">
                <span class="timeline-dot">@if ($index < $currentIndex)<x-icon name="check" class="icon-sm"/>@endif</span>
                <div>
                    <strong>{{ \App\Models\Order::STATUSES[$step] }}</strong>
                    @if ($index <= $currentIndex && $reached->has($step))
                        <span class="subtle xsmall">{{ tanggal($reached[$step]) }}</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
@endif