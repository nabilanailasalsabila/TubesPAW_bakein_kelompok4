<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'code' => $this->code,
            'channel' => $this->channel,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'pickup_at' => $this->pickup_at?->toIso8601String(),
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'notes' => $this->notes,
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'name' => $item->item_name,
                'qty' => $item->qty,
                'unit_price' => $item->unit_price,
                'subtotal' => $item->subtotal,
                'flavor' => $item->flavor?->name,
                'size' => $item->cakeSize?->label(),
                'cake_text' => $item->cake_text,
                'decoration_notes' => $item->decoration_notes,
                'reference_image_url' => $item->referenceUrl(),
            ])),
            'payment' => $this->whenLoaded('latestPayment', fn () => $this->latestPayment ? [
                'id' => $this->latestPayment->id,
                'method' => $this->latestPayment->method?->name,
                'amount' => $this->latestPayment->amount,
                'status' => $this->latestPayment->status,
                'status_label' => $this->latestPayment->statusLabel(),
            ] : null),
            'status_logs' => StatusLogResource::collection($this->whenLoaded('statusLogs')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}