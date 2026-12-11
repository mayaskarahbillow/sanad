<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Melbedran\Multira\Traits\Translatable;

class InventoryItem extends Model
{

use Translatable;

public function getTranslatableAttributes(): array
{
    return ['name'];
}

    protected $fillable = [
        'name',
        'code',
        'unit',
        'minimum_quantity',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'minimum_quantity' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    public function distributionItems()
{
    return $this->hasMany(DistributionItem::class);
}
}