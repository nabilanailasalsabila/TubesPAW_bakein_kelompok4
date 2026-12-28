<?php
namespace App\Http\Controllers\Akun;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
/**
* Halaman Ringkasan Penjualan (use case "Masuk ke Dashboard").
*/
class RingkasanController extends Controller
{
    public function __invoke(): View
    {
        $paid = fn () => Order::whereNotIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'dibatalkan']);
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $revenueToday = (int) $paid()->whereDate('created_at', $today)->sum('total');
        $revenueYesterday = (int) $paid()->whereDate('created_at', $yesterday)->sum('total');
        $trxToday = $paid()->whereDate('created_at', $today)->count();
        $avgOrder = $trxToday > 0 ? (int) round($revenueToday / $trxToday) : 0;
        $growth = $revenueYesterday > 0 ? round(($revenueToday - $revenueYesterday) / $revenueYesterday * 100, 1) : null;
        $chart = collect(range(6, 0))->map(function ($daysAgo) use ($paid) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'label' => $date->locale('id')->translatedFormat('D'),
                'date' => $date->locale('id')->translatedFormat('j M'),
                'total' => (int) $paid()->whereDate('created_at', $date)->sum('total'),
            ];
        });
        $chartMax = max(1, $chart->max('total'));
        $attention = Order::with('items')
            ->whereIn('status', ['menunggu_verifikasi', 'disetujui', 'diproses', 'siap_diambil'])
            ->orderByRaw("CASE status WHEN 'menunggu_verifikasi' THEN 1 WHEN 'siap_diambil' THEN 2 ELSE 3 END")
            ->orderBy('pickup_at')
            ->take(5)
            ->get();
        $lowStock = Product::active()->where('is_custom_design', false)->where('stock', '<=', 3)->orderBy('stock')->take(4)->get();
        return view('akun.ringkasan', [
            'revenueToday' => $revenueToday,
            'growth' => $growth,
            'trxToday' => $trxToday,
            'avgOrder' => $avgOrder,
            'pendingVerification' => Order::where('status', 'menunggu_verifikasi')->count(),
            'inProduction' => Order::whereIn('status', ['disetujui', 'diproses'])->count(),
            'chart' => $chart,
            'chartMax' => $chartMax,
            'attention' => $attention,
            'lowStock' => $lowStock,
        ]);
    }
}