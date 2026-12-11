<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use App\Models\Warehouse;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('inventory.view');

        $filters = $request->validate([
            'type' => [
                'nullable',
                Rule::in(['in', 'out']),
            ],

            'warehouse_id' => [
                'nullable',
                'exists:warehouses,id',
            ],
        ]);

        $query = StockMovement::with([
            'stock.warehouse',
            'stock.item',
            'creator',
        ]);

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['warehouse_id'])) {
            $warehouseId = $filters['warehouse_id'];

            $query->whereHas('stock', function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId);
            });
        }

        $movements = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::orderBy('name')->get();

        return view(
            'dashboard.pages.inventory.movements.index',
            compact('movements', 'warehouses')
        );
    }

    public function create()
    {
        Gate::authorize('inventory.manage');

        $warehouses = Warehouse::where('is_active', true)
            ->orderBy('name')
            ->get();

        $items = InventoryItem::where('is_active', true)
            ->orderBy('name')
            ->get();

        $donations = collect();

        if (Gate::allows('donations.view')) {
            $donations = Donation::where('type', 'in_kind')
                ->whereDoesntHave('stockMovement')
                ->latest()
                ->get();
        }

        return view(
            'dashboard.pages.inventory.movements.create',
            compact('warehouses', 'items', 'donations')
        );
    }

    public function store(
        Request $request,
        StockService $stockService
    ) {
        Gate::authorize('inventory.manage');

        $data = $request->validate([
            'warehouse_id' => [
                'required',
                'exists:warehouses,id',
            ],

            'inventory_item_id' => [
                'required',
                'exists:inventory_items,id',
            ],

            'type' => [
                'required',
                Rule::in(['in', 'out']),
            ],

            'donation_id' => [
                'nullable',
                'exists:donations,id',
            ],

            'quantity' => [
                'nullable',
                'required_without:donation_id',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:999999999.999',
            ],

            'movement_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        if (!empty($data['donation_id'])) {
            Gate::authorize('donations.view');
        }

        $stockService->record(
            (int) $data['warehouse_id'],
            (int) $data['inventory_item_id'],
            $data['type'],
            isset($data['quantity'])
                ? (string) $data['quantity']
                : null,
            $data['movement_date'],
            (int) auth('admin')->id(),
            $data['notes'] ?? null,
            isset($data['donation_id'])
                ? (int) $data['donation_id']
                : null
        );

        return redirect()
            ->route('dashboard.stock-movements.index')
            ->with(
                'success',
                __('website.stock_movement_recorded_successfully')
            );
    }
}