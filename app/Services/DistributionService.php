<?php

namespace App\Services;

use App\Models\AidRequest;
use App\Models\Distribution;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DistributionService
{
    public function __construct(
        private StockService $stockService
    ) {
    }

    public function distribute(
        int $aidRequestId,
        int $warehouseId,
        array $items,
        string $distributionDate,
        int $adminId,
        ?string $notes = null
    ): Distribution {

        return DB::transaction(function () use (
            $aidRequestId,
            $warehouseId,
            $items,
            $distributionDate,
            $adminId,
            $notes
        ) {

            $aidRequest = AidRequest::query()
                ->lockForUpdate()
                ->findOrFail($aidRequestId);

            if ($aidRequest->status !== 'approved') {
                throw ValidationException::withMessages([
                    'aid_request_id' => __('website.aid_cannot_be_distributed_for_an_unapproved_request'),
                ]);
            }

            if ($aidRequest->distribution()->exists()) {
                throw ValidationException::withMessages([
                    'aid_request_id' => __('website.aid_has_already_been_distributed_for_this_request'),
                ]);
            }

            if (empty($items)) {
                throw ValidationException::withMessages([
                    'items' => __('website.at_least_one_item_must_be_added'),
                ]);
            }

            $itemIds = array_map(
                fn ($item) => (int) $item['inventory_item_id'],
                $items
            );

            if (count($itemIds) !== count(array_unique($itemIds))) {
                throw ValidationException::withMessages([
                    'items' => __('website.an_item_cannot_be_repeated_within_the_same_distribution'),
                ]);
            }

            usort($items, function ($a, $b) {
                return (int) $a['inventory_item_id']
                    <=> (int) $b['inventory_item_id'];
            });

            $distribution = Distribution::create([
                'aid_request_id' => $aidRequest->id,
                'warehouse_id' => $warehouseId,
                'created_by' => $adminId,
                'distribution_date' => $distributionDate,
                'notes' => $notes,
            ]);

            foreach ($items as $item) {

                $movement = $this->stockService->record(
                    $warehouseId,
                    (int) $item['inventory_item_id'],
                    'out',
                    (string) $item['quantity'],
                    $distributionDate,
                    $adminId,
                    null,
                    null
                );

                $distribution->items()->create([
                    'inventory_item_id' =>
                        $item['inventory_item_id'],

                    'stock_movement_id' =>
                        $movement->id,

                    'quantity' =>
                        $movement->quantity,
                ]);
            }

            return $distribution;

        }, 3);
    }
}