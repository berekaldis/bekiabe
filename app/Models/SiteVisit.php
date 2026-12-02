<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    public $timestamps = false;

    protected $table = 'site_visits';

    protected $fillable = [
        'path',
        'session_hash',
        'device_type',
        'referrer_host',
        'visit_date',
        'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'visited_at' => 'datetime',
        ];
    }
}
