<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    /** Urutan status sesuai alur APSI. */
    public const STATUSES = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'disetujui' => 'Disetujui',
        'diproses' => 'Diproses',
        'siap_diambil' => 'Siap Diambil',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /** Tahapan yang ditampilkan di timeline pelanggan. */
    public const TIMELINE = [
        'menunggu_pembayaran', 'menunggu_verifikasi', 'disetujui',
        'diproses', 'siap_diambil', 'selesai',
    ];

    /** Status produksi berikutnya yang boleh dipilih kasir. */
    public const NEXT_PRODUCTION = [
        'disetujui' => 'diproses',
        'diproses' => 'siap_diambil',
        'siap_diambil' => 'selesai',
    ];

    protected $fillable = [
        'code', 'channel', 'user_id', 'cashier_id', 'customer_name', 'customer_phone',
        'pickup_at', 'subtotal', 'discount', 'tax', 'total', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'pickup_at' => 'datetime',
            'subtotal' => 'integer',
            'discount' => 'integer',
            'tax' => 'integer',
            'total' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->code)) {
                $prefix = $order->channel === 'pos' ? 'POS-' : 'BKI-';
                $next = (static::withTrashed()->max('id') ?? 0) + 1;
                $order->code = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(StatusLog::class)->orderBy('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isEditableByCustomer(): bool
    {
        return $this->channel === 'online' && $this->status === 'menunggu_pembayaran';
    }

    /**
     * Ubah status dan catat ke status_logs dalam satu langkah.
     */
    public function changeStatus(string $to, ?User $by = null, ?string $note = null): void
    {
        $from = $this->status;
        $this->status = $to;
        $this->save();

        $this->statusLogs()->create([
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => $by?->id,
            'note' => $note,
        ]);
    }

    public function waLink(string $message): ?string
    {
        if (! $this->customer_phone) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $this->customer_phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }
}
