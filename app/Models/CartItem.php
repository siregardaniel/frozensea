<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function getSubtotalAttribute(): int
    {
        if (! $this->product) {
            return 0;
        }

        return (int) ($this->product->price * $this->quantity);
    }

    public function getIssueMessageAttribute(): ?string
    {
        $product = $this->product;

        if (! $product || $product->trashed()) {
            return 'Produk sudah tidak tersedia (dihapus). Hapus item ini untuk melanjutkan checkout.';
        }

        if ($product->status !== 'Aktif') {
            return 'Produk sedang tidak aktif. Hapus item ini untuk melanjutkan checkout.';
        }

        if ($product->stock <= 0) {
            return 'Stok produk sedang habis. Hapus item ini untuk melanjutkan checkout.';
        }

        if ($this->quantity > $product->stock) {
            return "Jumlah melebihi stok tersedia ({$product->stock} {$product->unit}). Sesuaikan jumlah sebelum checkout.";
        }

        return null;
    }

    public function hasBlockingIssue(): bool
    {
        return $this->issue_message !== null;
    }
}
