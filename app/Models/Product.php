<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const LOW_STOCK_THRESHOLD = 10;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'unit',
        'image',
        'stock_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', '<=', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<', self::LOW_STOCK_THRESHOLD);
    }

    public function isOutOfStock(): bool
    {
        return (int) $this->stock_quantity <= 0;
    }

    public function isLowStock(): bool
    {
        $qty = (int) $this->stock_quantity;

        return $qty > 0 && $qty < self::LOW_STOCK_THRESHOLD;
    }

    public function stockStatus(): string
    {
        if ($this->isOutOfStock()) {
            return 'out';
        }

        if ($this->isLowStock()) {
            return 'low';
        }

        return 'ok';
    }

    public function getFormattedPriceAttribute(): string
    {
        $price = (float) ($this->price ?? 0);
        if ($price <= 0) {
            return 'Contact for price';
        }
        $formatted = 'ETB ' . number_format($price, 2);
        return $this->unit ? "{$formatted} / {$this->unit}" : $formatted;
    }

    public function getImageUrlAttribute(): ?string
    {
        $path = ltrim((string) ($this->image ?? ''), '/');
        if ($path === '') {
            return null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (is_file(public_path($path))) {
            return asset($path);
        }
        return null;
    }
}
