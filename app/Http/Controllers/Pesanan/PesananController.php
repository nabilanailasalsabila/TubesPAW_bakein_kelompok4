<?php

namespace App\Http\Controllers\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pesanan\UpdateOrderRequest;
use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Riwayat, detail, ubah, dan batal pesanan milik pelanggan.
 * Pemilik: Nabila Naila Salsabila
 */
class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('pesanan.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.flavor', 'items.cakeSize', 'items.product', 'statusLogs.changer', 'payments.method']);

        return view('pesanan.show', compact('order'));
    }

    public function edit(Request $request, Order $order): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('update', $order)) {
            return redirect()->route('pesanan.show', $order)->with('error', 'Pesanan yang sudah dibayar tidak bisa diubah lagi.');
        }

        $item = $order->items()->first();

        return view('pesanan.form', PesanController::formData($request) + [
            'order' => $order,
            'item' => $item,
            'selectedDesign' => $item?->product,
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $flavor = Flavor::findOrFail($request->integer('flavor_id'));
        $size = CakeSize::findOrFail($request->integer('cake_size_id'));
        $product = $request->filled('product_id') ? Product::find($request->integer('product_id')) : null;
        $price = $size->price + $flavor->extra_price;
        $item = $order->items()->first();

        $reference = $item->reference_image;
        if ($request->hasFile('reference_image') || $request->boolean('remove_reference')) {
            if ($reference) {
                Storage::disk('public')->delete($reference);
            }
            $reference = $request->hasFile('reference_image') ? $request->file('reference_image')->store('referensi', 'public') : null;
        }

        $order->update([
            'customer_name' => $request->input('customer_name'),
            'customer_phone' => $request->input('customer_phone'),
            'pickup_at' => Carbon::parse($request->input('pickup_date').' '.$request->input('pickup_time')),
            'subtotal' => $price,
            'total' => $price,
        ]);

        $item->update([
            'product_id' => $product?->id,
            'flavor_id' => $flavor->id,
            'cake_size_id' => $size->id,
            'item_name' => 'Custom Cake '.($product?->name ?? 'Desain Bebas'),
            'unit_price' => $price,
            'subtotal' => $price,
            'cake_text' => $request->input('cake_text'),
            'decoration_notes' => $request->input('decoration_notes'),
            'reference_image' => $reference,
        ]);

        return redirect()->route('pesanan.show', $order)->with('success', 'Detail pesanan berhasil diperbarui.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($request->user()->cannot('cancel', $order)) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak bisa dibatalkan dari web. Hubungi admin lewat WhatsApp.');
        }

        $order->changeStatus('dibatalkan', $request->user(), 'Dibatalkan oleh pelanggan.');

        return redirect()->route('pesanan.index')->with('success', 'Pesanan '.$order->code.' sudah dibatalkan.');
    }
}