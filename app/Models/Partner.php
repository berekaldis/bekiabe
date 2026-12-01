<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $table = 'partners';

    public const TYPES = [
        'hotel'        => 'Hotel',
        'restaurant'   => 'Restaurant',
        'cafe'         => 'Café',
        'bakery'       => 'Bakery',
        'manufacturer' => 'Manufacturer',
        'supplier'     => 'Supplier',
        'distributor'  => 'Distributor',
        'logistics'    => 'Logistics',
        'consulting'   => 'Consulting',
    ];

    protected $fillable = [
        'name',
        'description',
        'logo',
        'website',
        'contact_person',
        'email',
        'phone',
        'address',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        $key = strtolower((string) $this->type);
        return self::TYPES[$key] ?? ucfirst($key);
    }

    public function getLogoUrlAttribute(): ?string
    {
        $path = ltrim((string) ($this->logo ?? ''), '/');
        if ($path === '' || str_contains($path, 'fa-')) {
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

    public function getSafeWebsiteAttribute(): ?string
    {
        $url = trim((string) ($this->website ?? ''));
        if ($url === '') {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            if (preg_match('/^[a-z0-9.-]+\.[a-z]{2,}(\/.*)?$/i', $url)) {
                $url = 'https://' . $url;
            } else {
                return null;
            }
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }
}
