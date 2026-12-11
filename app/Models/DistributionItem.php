<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionItem extends Model
{
    protected $fillable = [
        'distribution_id',
        'inventory_item_id',
        'stock_movement_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public function distribution()
    {
        return $this->belongsTo(Distribution::class);
    }

    public function item()
    {
        return $this->belongsTo(
            InventoryItem::class,
            'inventory_item_id'
        );
    }

    public function stockMovement()
    {
        return $this->belongsTo(StockMovement::class);
    }
}
