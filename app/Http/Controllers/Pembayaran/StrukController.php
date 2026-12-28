<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Mencetak Struk". Hanya pemilik pesanan atau staf (anti IDOR).
 * Pemilik: Davina Farodisa
 */
class StrukController extends Controller
{
    public function __invoke(Order $order): View
    {
        Gate::authorize('view', $order);

        abort_unless(in_array($order->status, ['disetujui', 'diproses', 'siap_diambil', 'selesai'], true), 404);

        $order->load(['items.flavor', 'items.cakeSize', 'cashier', 'payments' => fn ($q) => $q->where('status', 'terverifikasi')->with('method')]);

        return view('pembayaran.struk', compact('order'));
    }
}