<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\UploadProofRequest;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Membayar Pesanan". Pemilik: Davina Farodisa
 */
class PembayaranController extends Controller
{
    public function create(Request $request, Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('pay', $order)) {
            return redirect()->route('pesanan.show', $order)->with('info', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        $order->load(['items.flavor', 'items.cakeSize', 'latestPayment']);
        $methods = PaymentMethod::where('is_active', true)->where('for_online', true)->orderBy('type')->get();

        return view('pembayaran.bayar', compact('order', 'methods'));
    }

    public function store(UploadProofRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order) {
            $order->payments()->create([
                'payment_method_id' => $request->integer('payment_method_id'),
                'amount' => $order->total,
                'proof_image' => $request->file('proof_image')->store('bukti', 'public'),
                'status' => 'menunggu',
            ]);

            $order->changeStatus('menunggu_verifikasi', $request->user(), 'Bukti pembayaran diunggah pelanggan.');
        });

        return redirect()->route('pesanan.show', $order)->with('success', 'Bukti pembayaran terkirim. Admin akan memeriksanya maksimal 1 x 24 jam.');
    }
}
