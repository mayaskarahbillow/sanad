<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AidRequest;
use App\Models\Distribution;
use App\Models\InventoryItem;
use App\Models\Warehouse;
use App\Services\DistributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('distributions.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'warehouse_id' => [
                'nullable',
                'exists:warehouses,id',
            ],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:date_from',
            ],
        ]);

        $query = Distribution::with([
            'aidRequest.beneficiary',
            'aidRequest.project',
            'warehouse',
            'creator',
        ])->withCount('items');

        if ($request->filled('q')) {
            $search = $filters['q'];

            $query->whereHas('aidRequest', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhereHas('beneficiary', function ($b) use ($search) {
                            $b->where('full_name', 'like', '%' . $search . '%');
                        });
                });
            });
        }

        if ($request->filled('warehouse_id')) {
            $query->where(
                'warehouse_id',
                $filters['warehouse_id']
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'distribution_date',
                '>=',
                $filters['date_from']
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'distribution_date',
                '<=',
                $filters['date_to']
            );
        }

        $distributions = $query->latest()
            ->paginate(15)
            ->withQueryString();

        $warehouses = Warehouse::orderBy('name')->get();

        return view(
            'dashboard.pages.distributions.index',
            compact('distributions', 'warehouses')
        );
    }

    public function create()
    {
        Gate::authorize('distributions.view');
        Gate::authorize('distributions.create');

        $aidRequests = AidRequest::with([
            'beneficiary',
            'project',
        ])
            ->where('status', 'approved')
            ->whereDoesntHave('distribution')
            ->latest()
            ->get();

        $warehouses = Warehouse::where('is_active', true)
            ->orderBy('name')
            ->get();

        $items = InventoryItem::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'dashboard.pages.distributions.create',
            compact('aidRequests', 'warehouses', 'items')
        );
    }

    public function store(
        Request $request,
        DistributionService $distributionService
    ) {
        Gate::authorize('distributions.view');
        Gate::authorize('distributions.create');

        $data = $request->validate([
            'aid_request_id' => [
                'required',
                'integer',
                'exists:aid_requests,id',
            ],

            'warehouse_id' => [
                'required',
                'integer',
                'exists:warehouses,id',
            ],

            'distribution_date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],

            'items.*.inventory_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:inventory_items,id',
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:999999999.999',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $distribution = $distributionService->distribute(
            (int) $data['aid_request_id'],
            (int) $data['warehouse_id'],
            $data['items'],
            $data['distribution_date'],
            (int) auth('admin')->id(),
            $data['notes'] ?? null
        );

        return redirect()
            ->route(
                'dashboard.distributions.show',
                $distribution
            )
            ->with(
                'success',
                __('website.aid_distribution_completed_successfully')
            );
    }

    public function show(Distribution $distribution)
    {
        Gate::authorize('distributions.view');

        $distribution->load([
            'aidRequest.beneficiary',
            'aidRequest.project',
            'warehouse',
            'creator',
            'items.item',
            'items.stockMovement',
        ]);

        return view(
            'dashboard.pages.distributions.show',
            compact('distribution')
        );
    }

    public function edit(Distribution $distribution)
    {
        Gate::authorize('distributions.view');
        Gate::authorize('distributions.update');

        $distribution->load([
            'aidRequest.beneficiary',
            'aidRequest.project',
            'warehouse',
            'items.item',
        ]);

        return view(
            'dashboard.pages.distributions.edit',
            compact('distribution')
        );
    }

    public function update(
        Request $request,
        Distribution $distribution
    ) {
        Gate::authorize('distributions.view');
        Gate::authorize('distributions.update');

        $data = $request->validate([
            'notes' => [
                'present',
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $distribution->update([
            'notes' => $data['notes'],
        ]);

        return redirect()
            ->route(
                'dashboard.distributions.show',
                $distribution
            )
            ->with(
                'success',
                __('website.distribution_notes_updated_successfully')
            );
    }
}