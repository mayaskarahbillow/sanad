<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'warehouse_stock_id',
        'donation_id',
        'created_by',
        'type',
        'quantity',
        'movement_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'movement_date' => 'date',
    ];

    public function stock()
    {
        return $this->belongsTo(
            WarehouseStock::class,
            'warehouse_stock_id'
        );
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function creator()
    {
        return $this->belongsTo(
            Admin::class,
            'created_by'
        );
    }

    public function distributionItem()
{
    return $this->hasOne(DistributionItem::class);
}
}