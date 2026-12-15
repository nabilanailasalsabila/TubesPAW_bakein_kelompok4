<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UpdateStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Use case APSI "Memperbarui Produksi" (Mengubah Status Pesanan).
 * Pemilik: Nabila Naila Salsabila
 */
class ProduksiController extends Controller
{
    public const COLUMNS = [
        'disetujui' => 'Antrean produksi',
        'diproses' => 'Sedang dibuat',
        'siap_diambil' => 'Siap diambil',
    ];

    public function index(): View
    {
        $orders = Order::where('channel', 'online')
            ->whereIn('status', array_keys(self::COLUMNS))
            ->with(['items.flavor', 'items.cakeSize'])
            ->orderBy('pickup_at')
            ->get()
            ->groupBy('status');

        $doneToday = Order::where('channel', 'online')->where('status', 'selesai')->whereDate('updated_at', today())->count();

        return view('pesanan.produksi', ['columns' => self::COLUMNS, 'orders' => $orders, 'doneToday' => $doneToday]);
    }

    public function update(UpdateStatusRequest $request, Order $order): RedirectResponse
    {
        $order->changeStatus($request->input('status'), $request->user(), $request->input('note'));

        $message = match ($order->status) {
            'diproses' => 'Pesanan '.$order->code.' mulai dibuat.',
            'siap_diambil' => 'Pesanan '.$order->code.' siap diambil. Kabari pelanggan lewat WhatsApp.',
            default => 'Pesanan '.$order->code.' selesai dan sudah diambil.',
        };

        return back()->with('success', $message);
    }
}