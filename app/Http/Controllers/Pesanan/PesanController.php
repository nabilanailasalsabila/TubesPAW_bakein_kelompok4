<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\StoreOrderRequest;
use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Use case APSI "Memesan Custom Cake". Pemilik: Nabila Naila Salsabila
 */
class PesanController extends Controller
{
    public function create(Request $request): View
    {
        return view('pesanan.form', $this->formData($request) + [
            'order' => new Order([
                'customer_name' => $request->user()->name,
                'customer_phone' => $request->user()->phone,
            ]),
            'item' => null,
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $order = DB::transaction(function () use ($request) {
            $flavor = Flavor::findOrFail($request->integer('flavor_id'));
            $size = CakeSize::findOrFail($request->integer('cake_size_id'));
            $product = $request->filled('product_id') ? Product::find($request->integer('product_id')) : null;
            $price = $size->price + $flavor->extra_price;

            $order = Order::create([
                'channel' => 'online',
                'user_id' => $request->user()->id,
                'customer_name' => $request->input('customer_name'),
                'customer_phone' => $request->input('customer_phone'),
                'pickup_at' => Carbon::parse($request->input('pickup_date').' '.$request->input('pickup_time')),
                'subtotal' => $price,
                'total' => $price,
                'status' => 'menunggu_pembayaran',
            ]);

            $order->items()->create([
                'product_id' => $product?->id,
                'flavor_id' => $flavor->id,
                'cake_size_id' => $size->id,
                'item_name' => 'Custom Cake '.($product?->name ?? 'Desain Bebas'),
                'qty' => 1,
                'unit_price' => $price,
                'subtotal' => $price,
                'cake_text' => $request->input('cake_text'),
                'decoration_notes' => $request->input('decoration_notes'),
                'reference_image' => $request->hasFile('reference_image') ? $request->file('reference_image')->store('referensi', 'public') : null,
            ]);

            $order->statusLogs()->create([
                'to_status' => 'menunggu_pembayaran',
                'changed_by' => $request->user()->id,
                'note' => 'Pesanan dibuat oleh pelanggan.',
            ]);

            return $order;
        });

        $next = \Illuminate\Support\Facades\Route::has('pembayaran.create')
            ? route('pembayaran.create', $order)
            : route('pesanan.show', $order);

        return redirect($next)->with('success', 'Pesanan '.$order->code.' tersimpan. Lanjutkan pembayaran agar pesanan bisa diproses.');
    }

    /**
     * Data pilihan untuk form pesan dan form ubah pesanan.
     */
    public static function formData(Request $request): array
    {
        $designs = Product::active()->where('is_custom_design', true)->orderBy('name')->get();

        return [
            'designs' => $designs,
            'selectedDesign' => $request->filled('desain') ? $designs->firstWhere('slug', $request->input('desain')) : null,
            'flavors' => Flavor::where('is_active', true)->orderBy('extra_price')->get(),
            'sizes' => CakeSize::where('is_active', true)->orderBy('diameter_cm')->get(),
            'minDate' => now()->addDays(2)->toDateString(),
            'maxDate' => now()->addDays(60)->toDateString(),
        ];
    }
}