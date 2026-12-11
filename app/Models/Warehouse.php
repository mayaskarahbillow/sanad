<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $fillable = [
        'name',
        'location',
        'manager_name',
        'phone',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stocks()
{
    return $this->hasMany(WarehouseStock::class);
}

public function distributions()
{
    return $this->hasMany(Distribution::class);
}
}