<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'Menunggu Pembayaran';
    public const STATUS_PENDING_VERIFICATION = 'Menunggu Verifikasi';
    public const STATUS_PROCESSING = 'Diproses';
    public const STATUS_SHIPPED = 'Dikirim';
    public const STATUS_COMPLETED = 'Selesai';
    public const STATUS_CANCELLED = 'Dibatalkan';

    protected $fillable = [
        'user_id',
        'order_number',
        'order_date',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'total_amount',
        'status',
        'cancelled_at',
        'cancel_reason',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'cancelled_at' => 'datetime',
        'total_amount' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === self::STATUS_PENDING_PAYMENT && $this->cancelled_at === null;
    }

    public function canBeCancelledByAdmin(): bool
    {
        return $this->status === self::STATUS_PENDING_PAYMENT && $this->cancelled_at === null;
    }

    public function canUploadProof(): bool
    {
        if ($this->status !== self::STATUS_PENDING_PAYMENT) {
            return false;
        }

        if (! $this->payment) {
            return false;
        }

        return in_array($this->payment->status, [
            Payment::STATUS_PENDING_PAYMENT,
            Payment::STATUS_REJECTED,
        ], true);
    }

    public function nextAllowedProcessStatus(): ?string
    {
        return match ($this->status) {
            self::STATUS_PROCESSING => self::STATUS_SHIPPED,
            self::STATUS_SHIPPED => self::STATUS_COMPLETED,
            default => null,
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'badge-status-pending',
            self::STATUS_PENDING_VERIFICATION => 'badge-status-verify',
            self::STATUS_PROCESSING => 'badge-status-processing',
            self::STATUS_SHIPPED => 'badge-status-shipped',
            self::STATUS_COMPLETED => 'badge-status-completed',
            self::STATUS_CANCELLED => 'badge-status-cancelled',
            default => 'bg-secondary',
        };
    }
}
