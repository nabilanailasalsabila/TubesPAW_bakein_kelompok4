<?php

namespace App\Http\Controllers\Api\Pesanan;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\StatusLogResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/**
 * API GET pesanan. Pelanggan hanya melihat pesanan miliknya (anti IDOR).
 * Pemilik: Nabila Naila Salsabila
 */
class OrderApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $orders = Order::query()
            ->with(['items.flavor', 'items.cakeSize', 'latestPayment.method'])
            ->when(! $user->isInternal(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('channel'), fn ($q) => $q->where('channel', $request->input('channel')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return OrderResource::collection($orders);
    }

    public function show(Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return new OrderResource($order->load(['items.flavor', 'items.cakeSize', 'latestPayment.method', 'statusLogs']));
    }

    public function statusLogs(Order $order): AnonymousResourceCollection
    {
        Gate::authorize('view', $order);

        return StatusLogResource::collection($order->statusLogs()->with('changer')->get());
    }
}
