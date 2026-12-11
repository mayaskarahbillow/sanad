<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('inventory.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:0,1'],
        ]);

        $query = InventoryItem::query()
            ->withSum('stocks as total_quantity', 'quantity');

        if (!empty($filters['q'])) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status']);
        }

        $items = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.pages.inventory.items.index',
            compact('items')
        );
    }

    public function create()
    {
        Gate::authorize('inventory.manage');

        return view(
            'dashboard.pages.inventory.items.create'
        );
    }

    public function store(Request $request)
{
    Gate::authorize('inventory.manage');

    $data = $this->validatedData($request);

    $translation = $request->validate([
        'name_en' => ['nullable', 'string', 'max:255'],
    ])['name_en'] ?? null;

    $data['is_active'] = true;

    $model = new InventoryItem();

    $existing = $model->getTranslationFromJson(
        $data['name'],
        'en'
    );

    if ($translation && $existing !== null && $existing !== $translation) {
        throw ValidationException::withMessages([
            'name_en' => app()->getLocale() === 'ar'
                ? 'يوجد ترجمة مختلفة لهذا الاسم مسبقاً.'
                : 'A different translation already exists for this name.',
        ]);
    }

    $item = InventoryItem::create($data);

    if ($translation && $existing === null) {
        $item->addTranslationToJson(
            $item->name,
            'en',
            $translation
        );
    }

    return redirect()
        ->route('dashboard.inventory-items.index')
        ->with('success', __('website.item_added_successfully'));
}

    public function show(InventoryItem $inventoryItem)
    {
        Gate::authorize('inventory.view');

        $inventoryItem->load('stocks.warehouse');

        return view(
            'dashboard.pages.inventory.items.show',
            compact('inventoryItem')
        );
    }

    public function edit(InventoryItem $inventoryItem)
    {
        Gate::authorize('inventory.manage');

        return view(
            'dashboard.pages.inventory.items.edit',
            compact('inventoryItem')
        );
    }

    public function update(
        Request $request,
        InventoryItem $inventoryItem
    ) {
        Gate::authorize('inventory.manage');

        $data = $this->validatedData(
            $request,
            $inventoryItem
        );

        DB::transaction(function () use (
            $inventoryItem,
            $data
        ) {
            $item = InventoryItem::query()
                ->lockForUpdate()
                ->findOrFail($inventoryItem->id);

            if (
                $item->stocks()->exists() &&
                (
                    $item->unit !== $data['unit'] ||
                    $item->name !== $data['name']
                )
            ) {
                throw ValidationException::withMessages([
                    'unit' => __('website.the_item_name_or_unit_cannot_be_changed_after_stock_has_been_recorded'),
                ]);
            }

            $item->update($data);
        });

        return redirect()
            ->route('dashboard.inventory-items.index')
            ->with('success', __('website.item_updated_successfully'));
    }

    public function updateStatus(
        Request $request,
        InventoryItem $inventoryItem
    ) {
        Gate::authorize('inventory.manage');

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use (
            $inventoryItem,
            $data
        ) {
            $item = InventoryItem::query()
                ->lockForUpdate()
                ->findOrFail($inventoryItem->id);

            if (
                !$data['is_active'] &&
                $item->stocks()
                    ->where('quantity', '>', 0)
                    ->exists()
            ) {
                throw ValidationException::withMessages([
                    'is_active' => __('website.an_item_with_available_stock_cannot_be_deactivated'),
                ]);
            }

            $item->update([
                'is_active' => $data['is_active'],
            ]);
        });

        return redirect()
            ->route('dashboard.inventory-items.index')
            ->with('success', __('website.item_status_updated_successfully'));
    }

    private function validatedData(
        Request $request,
        ?InventoryItem $item = null
    ): array {
        $uniqueCode = Rule::unique(
            'inventory_items',
            'code'
        );

        if ($item) {
            $uniqueCode->ignore($item->id);
        }

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:100',
                $uniqueCode,
            ],

            'unit' => [
                'required',
                'string',
                'max:100',
            ],

            'minimum_quantity' => [
                'required',
                'numeric',
                'decimal:0,3',
                'min:0',
                'max:999999999.999',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}