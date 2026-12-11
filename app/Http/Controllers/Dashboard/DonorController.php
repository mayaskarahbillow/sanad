<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class DonorController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('donors.view');

        $query = Donor::query();

        if ($request->filled('q')) {
            $search = $request->input('q');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if (in_array($request->input('type'), ['individual', 'organization'], true)) {
            $query->where('type', $request->input('type'));
        }

        if (in_array($request->input('status'), ['0', '1'], true)) {
            $query->where('is_active', $request->input('status'));
        }

        $donors = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.pages.donors.index',
            compact('donors')
        );
    }

    public function create()
    {
        Gate::authorize('donors.create');

        return view('dashboard.pages.donors.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('donors.create');

        $data = $this->validatedData($request);

        $data['is_active'] = true;

        Donor::create($data);

        return redirect()
            ->route('dashboard.donors.index')
            ->with('success', __('website.donor_added_successfully'));
    }

    public function show(Donor $donor)
    {
        Gate::authorize('donors.view');

        return view(
            'dashboard.pages.donors.show',
            compact('donor')
        );
    }

    public function edit(Donor $donor)
    {
        Gate::authorize('donors.update');

        return view(
            'dashboard.pages.donors.edit',
            compact('donor')
        );
    }

    public function update(Request $request, Donor $donor)
    {
        Gate::authorize('donors.update');

        $donor->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route('dashboard.donors.index')
            ->with('success', __('website.donor_updated_successfully'));
    }

    public function updateStatus(Request $request, Donor $donor)
    {
        Gate::authorize('donors.status');

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $donor->update([
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('dashboard.donors.index')
            ->with('success', __('website.donor_status_updated_successfully'));
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'type' => [
                'required',
                Rule::in(['individual', 'organization']),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}