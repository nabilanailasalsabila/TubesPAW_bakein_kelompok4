@php
    $tone = [
        'menunggu_pembayaran' => 'badge-amber',
        'menunggu_verifikasi' => 'badge-warning',
        'disetujui' => 'badge-info',
        'diproses' => 'badge-brand',
        'siap_diambil' => 'badge-success',
        'selesai' => 'badge-success',
        'dibatalkan' => 'badge-danger',
    ][$status] ?? '';
@endphp
<span class="badge badge-dot {{ $tone }}">{{ \App\Models\Order::STATUSES[$status] ?? $status }}</span>
