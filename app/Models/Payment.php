<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'Menunggu Pembayaran';
    public const STATUS_PENDING_VERIFICATION = 'Menunggu Verifikasi';
    public const STATUS_VERIFIED = 'Terverifikasi';
    public const STATUS_REJECTED = 'Ditolak';

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'proof',
        'status',
        'rejection_reason',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'badge-status-pending',
            self::STATUS_PENDING_VERIFICATION => 'badge-status-verify',
            self::STATUS_VERIFIED => 'badge-status-completed',
            self::STATUS_REJECTED => 'badge-status-cancelled',
            default => 'bg-secondary',
        };
    }

    public function getBankDetailsAttribute(): ?array
    {
        return config('frozensea.bank_accounts.' . $this->payment_method);
    }
}
