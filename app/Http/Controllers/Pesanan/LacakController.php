<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\LacakRequest;
use App\Models\Order;
use Illuminate\View\View;

/**
 * Use case APSI "Melacak Status Pesanan" (halaman publik).
 * Hanya menampilkan ringkasan status, tanpa data pribadi atau bukti bayar.
 */
class LacakController extends Controller
{
    public function index(): View
    {
        return view('pesanan.lacak', ['order' => null]);
    }

    public function search(LacakRequest $request): View
    {
        $code = $request->input('code');
        if (! str_contains($code, '-')) {
            $code = substr($code, 0, 3).'-'.substr($code, 3);
        }

        $digits = fn (?string $phone) => preg_replace('/^(\+62|62|0)/', '', preg_replace('/\D/', '', (string) $phone));

        $order = Order::with(['statusLogs', 'items'])
            ->where('code', $code)
            ->where('channel', 'online')
            ->first();

        if (! $order || $digits($order->customer_phone) !== $digits($request->input('phone'))) {
            return view('pesanan.lacak', ['order' => null, 'notFound' => true]);
        }

        return view('pesanan.lacak', ['order' => $order]);
    }
}