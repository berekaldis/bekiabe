<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    protected $table = 'company_info';

    protected $fillable = [
        'name',
        'description',
        'established',
        'location',
        'phone',
        'email',
        'website',
        'logo',
        'motto',
        'vision',
        'mission',
        'hours',
    ];
}
