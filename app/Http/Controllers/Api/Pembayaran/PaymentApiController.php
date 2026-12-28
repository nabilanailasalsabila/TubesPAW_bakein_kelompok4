<?php

namespace App\Http\Controllers\Api\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

/**
 * API GET pembayaran. Pelanggan hanya melihat pembayaran pesanan miliknya.
 * Pemilik: Davina Farodisa
 */
class PaymentApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $payments = Payment::with(['method', 'order'])
            ->when(! $user->isInternal(), fn ($q) => $q->whereHas('order', fn ($o) => $o->where('user_id', $user->id)))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return PaymentResource::collection($payments);
    }

    public function show(Payment $payment): PaymentResource
    {
        Gate::authorize('view', $payment->order);

        return new PaymentResource($payment->load(['method', 'order']));
    }
}