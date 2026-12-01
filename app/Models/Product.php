<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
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
