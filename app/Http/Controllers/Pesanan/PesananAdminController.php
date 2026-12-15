<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\RejectOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Use case APSI "Menyetujui Pesanan" (Melihat Detail Pesanan dan Melakukan Approve).
 * Pemilik: Nabila Naila Salsabila
 */
class PesananAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status', 'menunggu_verifikasi');
        $status = $status === 'semua' || array_key_exists($status, Order::STATUSES) ? $status : 'menunggu_verifikasi';

        $counts = Order::where('channel', 'online')
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orders = Order::where('channel', 'online')
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment.method'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('code', 'like', $term)->orWhere('customer_name', 'like', $term)->orWhere('customer_phone', 'like', $term));
            })
            ->orderBy('pickup_at')
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.admin.index', compact('orders', 'status', 'counts'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'cashier', 'items.flavor', 'items.cakeSize', 'items.product', 'statusLogs.changer', 'payments.method', 'payments.verifier']);

        return view('pesanan.admin.show', compact('order'));
    }

    public function approve(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('approve', $order);

        DB::transaction(function () use ($request, $order) {
            $order->latestPayment?->update([
                'status' => 'terverifikasi',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'note' => null,
            ]);
            $order->changeStatus('disetujui', $request->user(), 'Pembayaran diverifikasi dan pesanan disetujui.');
        });

        return redirect()->route('admin.pesanan.show', $order)->with('success', 'Pesanan '.$order->code.' disetujui dan masuk antrean produksi.');
    }

    public function reject(RejectOrderRequest $request, Order $order): RedirectResponse
    {
        DB::transaction(function () use ($request, $order) {
            $order->latestPayment?->update([
                'status' => 'ditolak',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'note' => $request->input('note'),
            ]);
            $order->changeStatus('menunggu_pembayaran', $request->user(), 'Pembayaran ditolak: '.$request->input('note'));
        });

        return redirect()->route('admin.pesanan.show', $order)->with('info', 'Pembayaran ditolak. Pelanggan diminta mengunggah ulang bukti bayar.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        Gate::authorize('delete', $order);

        $order->delete();

        return redirect()->route('admin.pesanan.index', ['status' => 'semua'])->with('success', 'Pesanan '.$order->code.' dihapus dari daftar.');
    }
}