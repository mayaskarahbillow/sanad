<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('donations.view');

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(['cash', 'in_kind'])],
        ]);

        $query = Donation::with(['donor', 'project']);

        if (!empty($filters['q'])) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', '%' . $search . '%')
                    ->orWhereHas('donor', function ($donor) use ($search) {
                        $donor->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $donations = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.pages.donations.index',
            compact('donations')
        );
    }

    public function create()
    {
        Gate::authorize('donations.create');

        $donors = Donor::orderBy('name')->get();
        $projects = Project::orderBy('id')->get();

        return view(
            'dashboard.pages.donations.create',
            compact('donors', 'projects')
        );
    }

    public function store(Request $request)
    {
        Gate::authorize('donations.create');

        Donation::create(
            $this->validatedData($request)
        );

        return redirect()
            ->route('dashboard.donations.index')
            ->with('success', __('website.donation_added_successfully'));
    }

    public function show(Donation $donation)
    {
        Gate::authorize('donations.view');

        $donation->load(['donor', 'project']);

        return view(
            'dashboard.pages.donations.show',
            compact('donation')
        );
    }

    public function edit(Donation $donation)
    {
        Gate::authorize('donations.update');

        $donors = Donor::orderBy('name')->get();
        $projects = Project::orderBy('id')->get();

        return view(
            'dashboard.pages.donations.edit',
            compact('donation', 'donors', 'projects')
        );
    }

    public function update(Request $request, Donation $donation)
{
    Gate::authorize('donations.update');

    $data = $this->validatedData($request);

    DB::transaction(function () use ($donation, $data) {

        $lockedDonation = Donation::query()
            ->lockForUpdate()
            ->findOrFail($donation->id);

        if ($lockedDonation->stockMovement()->exists()) {
            throw ValidationException::withMessages([
                'type' => __('website.a_donation_already_received_into_inventory_cannot_be_modified'),
            ]);
        }

        $lockedDonation->update($data);

    });

    return redirect()
        ->route('dashboard.donations.index')
        ->with('success', __('website.donation_updated_successfully'));
}

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'donor_id' => [
                'required',
                'exists:donors,id',
            ],

            'project_id' => [
                'nullable',
                'exists:projects,id',
            ],

            'type' => [
                'required',
                Rule::in(['cash', 'in_kind']),
            ],

            'amount' => [
                'exclude_unless:type,cash',
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:9999999999999.99',
            ],

            'currency' => [
                'exclude_unless:type,cash',
                'required',
                'string',
                'regex:/^[A-Z]{3}$/',
            ],

            'item_name' => [
                'exclude_unless:type,in_kind',
                'required',
                'string',
                'max:255',
            ],

            'quantity' => [
                'exclude_unless:type,in_kind',
                'required',
                'numeric',
                'decimal:0,3',
                'min:0.001',
                'max:999999999.999',
            ],

            'unit' => [
                'exclude_unless:type,in_kind',
                'required',
                'string',
                'max:255',
            ],

            'donation_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $data['project_id'] = $data['project_id'] ?? null;
        $data['notes'] = $data['notes'] ?? null;

        if ($data['type'] === 'cash') {
            $data['item_name'] = null;
            $data['quantity'] = null;
            $data['unit'] = null;
        } else {
            $data['amount'] = null;
            $data['currency'] = null;
        }

        return $data;
    }
}