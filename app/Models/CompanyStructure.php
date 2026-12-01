<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyStructure extends Model
{
    protected $table = 'company_structure';

    public $timestamps = false;

    protected $fillable = [
        'position',
        'level',
        'parent_id',
        'reports_to',
        'order_index',
    ];
}
