<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatusLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'from_status' => $this->from_status,
            'to_status' => $this->to_status,
            'to_label' => Order::STATUSES[$this->to_status] ?? $this->to_status,
            'note' => $this->note,
            'changed_by' => $this->whenLoaded('changer', fn () => $this->changer?->name),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}