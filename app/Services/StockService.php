<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Donation;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    public function record(
        int $warehouseId,
        int $itemId,
        string $type,
        ?string $quantity,
        string $movementDate,
        int $adminId,
        ?string $notes = null,
        ?int $donationId = null
    ): StockMovement {
        return DB::transaction(function () use (
            $warehouseId,
            $itemId,
            $type,
            $quantity,
            $movementDate,
            $adminId,
            $notes,
            $donationId
        ) {
            if (!in_array($type, ['in', 'out'], true)) {
                throw ValidationException::withMessages([
                    'type' => __('website.invalid_movement_type'),
                ]);
            }

            $warehouse = Warehouse::query()
                ->lockForUpdate()
                ->findOrFail($warehouseId);

            $item = InventoryItem::query()
                ->lockForUpdate()
                ->findOrFail($itemId);

            if (!$warehouse->is_active) {
                throw ValidationException::withMessages([
                    'warehouse_id' => __('website.the_warehouse_is_inactive'),
                ]);
            }

            if (!$item->is_active) {
                throw ValidationException::withMessages([
                    'inventory_item_id' => __('website.the_item_is_inactive'),
                ]);
            }

            if ($donationId !== null) {
                $donation = Donation::query()
                    ->lockForUpdate()
                    ->findOrFail($donationId);

                if ($type !== 'in' || $donation->type !== 'in_kind') {
                    throw ValidationException::withMessages([
                        'donation_id' => __('website.only_in_kind_donations_can_be_received'),
                    ]);
                }

                if (StockMovement::where('donation_id', $donationId)->exists()) {
                    throw ValidationException::withMessages([
                        'donation_id' => __('website.this_donation_has_already_been_received'),
                    ]);
                }

                if (
                    trim($donation->item_name ?? '') !== trim($item->name) ||
                    trim($donation->unit ?? '') !== trim($item->unit)
                ) {
                    throw ValidationException::withMessages([
                        'inventory_item_id' => __('website.the_item_or_unit_does_not_match_the_donation'),
                    ]);
                }

                $quantity = $donation->quantity;
            }

            $amount = $this->toUnits($quantity);

            $stock = WarehouseStock::query()
                ->where('warehouse_id', $warehouseId)
                ->where('inventory_item_id', $itemId)
                ->lockForUpdate()
                ->first();

            if (!$stock) {
                $stock = WarehouseStock::create([
                    'warehouse_id' => $warehouseId,
                    'inventory_item_id' => $itemId,
                    'quantity' => 0,
                ]);
            }

            $current = $this->toUnits(
                $stock->quantity,
                true
            );

            if ($type === 'out' && $amount > $current) {
                throw InsufficientStockException::forQuantity();
            }

            $newQuantity = $type === 'in'
                ? $current + $amount
                : $current - $amount;

            if ($newQuantity > 999999999999) {
                throw ValidationException::withMessages([
                    'quantity' => __('website.the_quantity_exceeds_the_allowed_limit'),
                ]);
            }

            $stock->update([
                'quantity' => $this->fromUnits($newQuantity),
            ]);

            return StockMovement::create([
                'warehouse_stock_id' => $stock->id,
                'donation_id' => $donationId,
                'created_by' => $adminId,
                'type' => $type,
                'quantity' => $this->fromUnits($amount),
                'movement_date' => $movementDate,
                'notes' => $notes,
            ]);

        }, 3);
    }

    private function toUnits(
        ?string $value,
        bool $allowZero = false
    ): int {
        if (
            $value === null ||
            !preg_match('/^\d{1,9}(?:\.\d{1,3})?$/D', $value)
        ) {
            throw ValidationException::withMessages([
                'quantity' => __('website.invalid_quantity'),
            ]);
        }

        $parts = explode('.', $value, 2);

        $units = ((int) $parts[0] * 1000)
            + (int) str_pad($parts[1] ?? '', 3, '0');

        if (!$allowZero && $units === 0) {
            throw ValidationException::withMessages([
                'quantity' => __('website.quantity_must_be_greater_than_zero'),
            ]);
        }

        return $units;
    }

    private function fromUnits(int $units): string
    {
        return intdiv($units, 1000)
            . '.'
            . str_pad(
                (string) ($units % 1000),
                3,
                '0',
                STR_PAD_LEFT
            );
    }
}