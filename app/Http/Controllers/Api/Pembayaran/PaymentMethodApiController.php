<?php

namespace App\Http\Controllers\Api\Pembayaran;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentMethodResource;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API GET metode pembayaran aktif. Pemilik: Davina Farodisa
 */
class PaymentMethodApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $methods = PaymentMethod::where('is_active', true)
            ->when($request->input('for') === 'online', fn ($q) => $q->where('for_online', true))
            ->when($request->input('for') === 'pos', fn ($q) => $q->where('for_pos', true))
            ->orderBy('type')->orderBy('name')
            ->get();

        return PaymentMethodResource::collection($methods);
    }

    public function show(PaymentMethod $paymentMethod): PaymentMethodResource
    {
        abort_unless($paymentMethod->is_active, 404);

        return new PaymentMethodResource($paymentMethod);
    }
}