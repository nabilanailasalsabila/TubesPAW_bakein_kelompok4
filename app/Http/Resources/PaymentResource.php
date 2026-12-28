<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_code' => $this->whenLoaded('order', fn () => $this->order?->code),
            'method' => new PaymentMethodResource($this->whenLoaded('method')),
            'amount' => $this->amount,
            'cash_received' => $this->cash_received,
            'change_amount' => $this->change_amount,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'proof_image_url' => $this->proofUrl(),
            'note' => $this->note,
            'verified_at' => $this->verified_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}