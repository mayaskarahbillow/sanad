<?php

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

class InsufficientStockException extends ValidationException
{
    public static function forQuantity(): self
    {
        return static::withMessages([
            'quantity' => __('website.the_requested_quantity_exceeds_the_available_stock'),
        ]);
    }
}