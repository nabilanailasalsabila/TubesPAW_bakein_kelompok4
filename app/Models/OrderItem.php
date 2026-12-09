<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'flavor_id', 'cake_size_id', 'item_name', 'qty',
        'unit_price', 'subtotal', 'cake_text', 'reference_image', 'decoration_notes',
    ];

    protected function casts(): array
    {
        return ['qty' => 'integer', 'unit_price' => 'integer', 'subtotal' => 'integer'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function flavor(): BelongsTo
    {
        return $this->belongsTo(Flavor::class);
    }

    public function cakeSize(): BelongsTo
    {
        return $this->belongsTo(CakeSize::class);
    }

    public function referenceUrl(): ?string
    {
        return $this->reference_image ? asset('storage/'.$this->reference_image) : null;
    }
}
