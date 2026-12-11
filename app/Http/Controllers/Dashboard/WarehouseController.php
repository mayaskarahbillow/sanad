<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('warehouses.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $query = Warehouse::query();

        if (!empty($filters['q'])) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%')
                    ->orWhere('manager_name', 'like', '%' . $search . '%');
            });
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status']);
        }

        $warehouses = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.pages.warehouses.index',
            compact('warehouses')
        );
    }

    public function create()
    {
        Gate::authorize('warehouses.create');

        return view('dashboard.pages.warehouses.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('warehouses.create');

        $data = $this->validatedData($request);
        $data['is_active'] = true;

        Warehouse::create($data);

        return redirect()
            ->route('dashboard.warehouses.index')
            ->with('success', __('website.warehouse_added_successfully'));
    }

    public function show(Warehouse $warehouse)
    {
        Gate::authorize('warehouses.view');

        return view(
            'dashboard.pages.warehouses.show',
            compact('warehouse')
        );
    }

    public function edit(Warehouse $warehouse)
    {
        Gate::authorize('warehouses.update');

        return view(
            'dashboard.pages.warehouses.edit',
            compact('warehouse')
        );
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        Gate::authorize('warehouses.update');

        $warehouse->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route('dashboard.warehouses.index')
            ->with('success', __('website.warehouse_updated_successfully'));
    }

    public function updateStatus(Request $request, Warehouse $warehouse)
{
    Gate::authorize('warehouses.status');

    $data = $request->validate([
        'is_active' => ['required', 'boolean'],
    ]);

    DB::transaction(function () use ($warehouse, $data) {

        $lockedWarehouse = Warehouse::query()
            ->lockForUpdate()
            ->findOrFail($warehouse->id);

        if (
            !$data['is_active'] &&
            $lockedWarehouse->stocks()
                ->where('quantity', '>', 0)
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'is_active' => __('website.a_warehouse_containing_stock_cannot_be_deactivated'),
            ]);
        }

        $lockedWarehouse->update([
            'is_active' => $data['is_active'],
        ]);

    });

    return redirect()
        ->route('dashboard.warehouses.index')
        ->with('success', __('website.warehouse_status_updated_successfully'));
}

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'manager_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}