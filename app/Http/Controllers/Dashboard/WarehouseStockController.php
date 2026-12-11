<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class WarehouseStockController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('inventory.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'warehouse_id' => [
                'nullable',
                'exists:warehouses,id',
            ],
        ]);

        $query = WarehouseStock::with([
            'warehouse',
            'item',
        ]);

        if (!empty($filters['q'])) {
            $search = $filters['q'];

            $query->whereHas('item', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('code', 'like', '%' . $search . '%');
                });
            });
        }

        if (!empty($filters['warehouse_id'])) {
            $query->where(
                'warehouse_id',
                $filters['warehouse_id']
            );
        }

        $stocks = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::orderBy('name')->get();

        return view(
            'dashboard.pages.inventory.stocks.index',
            compact('stocks', 'warehouses')
        );
    }
}