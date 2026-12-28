<?php

namespace App\Http\Controllers\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\StorePosRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Use case APSI "Melayani Transaksi POS" (Memilih Produk, Menerima Pembayaran, Mencetak Struk).
 * Pemilik: Davina Farodisa
 */
class KasirController extends Controller
{
    public const TAX_RATE = 0.1;

    public function index(): View
    {
        $products = Product::active()->where('is_custom_design', false)->with('category')->orderBy('name')->get();
        $categories = Category::whereIn('id', $products->pluck('category_id'))->orderBy('name')->get();
        $order = ['tunai' => 0, 'qris' => 1, 'debit' => 2, 'transfer' => 3];
        $methods = PaymentMethod::where('is_active', true)->where('for_pos', true)->get()
            ->sortBy(fn ($m) => $order[$m->type] ?? 9)->values();
        $recent = Order::where('channel', 'pos')->whereDate('created_at', today())
            ->with('latestPayment.method')->latest('id')->take(6)->get();

        return view('pembayaran.kasir', compact('products', 'categories', 'methods', 'recent'));
    }

    public function store(StorePosRequest $request): RedirectResponse
    {
        $order = DB::transaction(function () use ($request) {
            $rows = collect($request->input('items'));
            $products = Product::whereIn('id', $rows->pluck('product_id'))->lockForUpdate()
                ->get()->keyBy('id');

            $items = $rows->map(function ($row) use ($products) {
                $product = $products[$row['product_id']];
                $qty = (int) $row['qty'];
                $product->decrement('stock', $qty);

                return [
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'qty' => $qty,
                    'unit_price' => $product->price,
                    'subtotal' => $product->price * $qty
                ];
            });

            $subtotal = $items->sum('subtotal');
            $tax = (int) round($subtotal * self::TAX_RATE);
            $total = $subtotal + $tax;
            $method = PaymentMethod::findOrFail($request->integer('payment_method_id'));
            $cash = $method->type === 'tunai' ? (int) $request->input('cash_received') : $total;

            $order = Order::create([
                'channel' => 'pos',
                'cashier_id' => $request->user()->id,
                'customer_name' => $request->input('customer_name') ?? 'Pelanggan Outlet',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'status' => 'selesai',
            ]);

            $order->items()->createMany($items->all());
            $order->payments()->create([
                'payment_method_id' => $method->id,
                'amount' => $total,
                'cash_received' => $cash,
                'change_amount' => $cash - $total,
                'status' => 'terverifikasi',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);

            $order->statusLogs()->create([
                'to_status' => 'selesai',
                'changed_by' => $request->user()->id,
                'note' => 'Transaksi kasir POS.',
            ]);

            return $order;
        });

        return redirect()->route('kasir.index')
            ->with('success', 'Transaksi '.$order->code.' berhasil. Kembalian '.rupiah($order->latestPayment->change_amount).'.')
            ->with('struk', $order->code);
    }
}