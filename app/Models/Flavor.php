<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flavor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'extra_price', 'color', 'is_active'];

    protected function casts(): array
    {
        return ['extra_price' => 'integer', 'is_active' => 'boolean'];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
