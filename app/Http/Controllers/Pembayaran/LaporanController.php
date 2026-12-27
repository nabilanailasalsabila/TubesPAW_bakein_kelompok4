<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\LaporanRequest;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Use case APSI "Membuat Laporan" dan "Mengekspor Laporan" (CSV dengan fputcsv).
 * Pemilik: Davina Farodisa
 */
class LaporanController extends Controller
{
    public const PAID = ['disetujui', 'diproses', 'siap_diambil', 'selesai'];

    public function index(LaporanRequest $request): View
    {
        $from = $request->from();
        $to = $request->to();
        $base = $this->query($request);

        $summary = [
            'revenue' => (clone $base)->sum('total'),
            'count' => (clone $base)->count(),
            'online' => (clone $base)->where('channel', 'online')->sum('total'),
            'pos' => (clone $base)->where('channel', 'pos')->sum('total'),
        ];
        $summary['average'] = $summary['count'] ? intdiv($summary['revenue'], $summary['count']) : 0;

        $byMethod = Payment::query()
            ->where('payments.status', 'terverifikasi')
            ->whereIn('order_id', (clone $base)->select('id'))
            ->join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method_id')
            ->groupBy('payment_methods.name')
            ->select('payment_methods.name', DB::raw('count(*) as total_trx'), DB::raw('sum(payments.amount) as total_amount'))
            ->orderByDesc('total_amount')
            ->get();

        $orders = (clone $base)->with(['latestPayment.method', 'cashier'])->latest('id')->paginate(15)->withQueryString();

        return view('pembayaran.laporan', compact('summary', 'byMethod', 'orders', 'from', 'to'));
    }

    public function export(LaporanRequest $request): StreamedResponse
    {
        $orders = $this->query($request)->with(['items', 'latestPayment.method', 'cashier'])->orderBy('id');
        $filename = 'laporan-bakein-'.$request->from().'-sampai-'.$request->to().'.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['Kode', 'Tanggal', 'Kanal', 'Pelanggan', 'Item', 'Subtotal', 'Pajak', 'Total', 'Metode', 'Status', 'Kasir'], ';');
            $orders->chunk(200, function ($chunk) use ($out) {
                foreach ($chunk as $order) {
                    fputcsv($out, [
                        $order->code,
                        $order->created_at->format('Y-m-d H:i'),
                        $order->channel === 'pos' ? 'Kasir POS' : 'Online',
                        $order->customer_name,
                        $order->items->map(fn ($i) => $i->qty.'x '.$i->item_name)->implode(', '),
                        $order->subtotal,
                        $order->tax,
                        $order->total,
                        $order->latestPayment?->method?->name,
                        $order->statusLabel(),
                        $order->cashier?->name,
                    ], ';');
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(LaporanRequest $request): Builder
    {
        return Order::query()
            ->whereIn('status', self::PAID)
            ->whereBetween('created_at', [$request->from().' 00:00:00', $request->to().' 23:59:59'])
            ->when($request->validated('channel'), fn ($q, $channel) => $q->where('channel', $channel));
    }
}