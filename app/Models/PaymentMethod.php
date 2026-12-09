<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class PaymentMethod extends Model
{
    use HasFactory;

    public const TYPES = [
        'qris' => 'QRIS',
        'transfer' => 'Transfer Bank',
        'tunai' => 'Tunai',
        'debit' => 'Kartu Debit',
    ];

    protected $fillable = [
        'name', 'type', 'bank_name', 'account_number', 'account_name',
        'qris_image', 'for_online', 'for_pos', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'for_online' => 'boolean',
            'for_pos' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function qrisUrl(): ?string
    {
        return $this->qris_image ? asset('storage/'.$this->qris_image) : null;
    }
}
