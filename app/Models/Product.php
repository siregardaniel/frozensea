<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'weight',
        'unit',
        'stock',
        'image',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'integer',
        'weight' => 'integer',
        'stock' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function isAvailable(): bool
    {
        return ! $this->trashed() && $this->status === 'Aktif' && $this->stock > 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedWeightAttribute(): string
    {
        if ($this->weight >= 1000) {
            $kg = $this->weight / 1000;
            $label = rtrim(rtrim(number_format($kg, 2, ',', '.'), '0'), ',');
            return $label . ' kg';
        }

        return $this->weight . ' g';
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . ltrim($this->image, '/'));
        }

        return asset('images/hero-seafood.jpg');
    }

    public function getAvailabilityLabelAttribute(): string
    {
        if ($this->trashed() || $this->status !== 'Aktif') {
            return 'Tidak Aktif';
        }

        if ($this->stock <= 0) {
            return 'Stok Habis';
        }

        if ($this->stock <= 5) {
            return 'Stok Terbatas';
        }

        return 'Tersedia';
    }
}
