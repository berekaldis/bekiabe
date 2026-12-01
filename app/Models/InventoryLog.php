<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLog extends Model
{
    protected $table = 'inventory_logs';

    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'quantity_change',
        'previous_quantity',
        'new_quantity',
        'reason',
        'reference_id',
        'created_by',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
