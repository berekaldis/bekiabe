<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'features',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getFeatureListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) ($this->features ?? '')))));
    }
}
