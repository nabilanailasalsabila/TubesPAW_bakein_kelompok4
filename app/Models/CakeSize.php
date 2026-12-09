<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CakeSize extends Model
{
    use HasFactory;

    protected $fillable = ['diameter_cm', 'portions', 'price', 'is_popular', 'is_active'];

    protected function casts(): array
    {
        return [
            'diameter_cm' => 'integer',
            'portions' => 'integer',
            'price' => 'integer',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function label(): string
    {
        return $this->diameter_cm.' cm, '.$this->portions.' porsi';
    }
}
