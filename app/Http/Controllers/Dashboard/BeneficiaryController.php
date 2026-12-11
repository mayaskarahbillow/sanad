<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('beneficiaries.view');

        $query = Beneficiary::query();

        if ($request->filled('q')) {
            $search = $request->input('q');

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        if (in_array($request->input('status'), ['0', '1'], true)) {
            $query->where('is_active', $request->input('status'));
        }

        if (in_array($request->input('gender'), ['male', 'female'], true)) {
            $query->where('gender', $request->input('gender'));
        }

        $beneficiaries = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.pages.beneficiaries.index',
            compact('beneficiaries')
        );
    }

    public function create()
    {
        Gate::authorize('beneficiaries.create');

        return view('dashboard.pages.beneficiaries.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('beneficiaries.create');

        $data = $this->validatedData($request);
        $data['is_active'] = true;

        Beneficiary::create($data);

        return redirect()
            ->route('dashboard.beneficiaries.index')
            ->with('success', __('website.beneficiary_added_successfully'));
    }

    public function show(Beneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.view');

        return view(
            'dashboard.pages.beneficiaries.show',
            compact('beneficiary')
        );
    }

    public function edit(Beneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.update');

        return view(
            'dashboard.pages.beneficiaries.edit',
            compact('beneficiary')
        );
    }

    public function update(
        Request $request,
        Beneficiary $beneficiary
    ) {
        Gate::authorize('beneficiaries.update');

        $beneficiary->update(
            $this->validatedData($request, $beneficiary)
        );

        return redirect()
            ->route('dashboard.beneficiaries.index')
            ->with('success', __('website.beneficiary_details_updated_successfully'));
    }

    public function updateStatus(
        Request $request,
        Beneficiary $beneficiary
    ) {
        Gate::authorize('beneficiaries.status');

        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $beneficiary->update($data);

        return back()->with(
            'success',
            __('website.beneficiary_status_updated_successfully')
        );
    }

    private function validatedData(
        Request $request,
        ?Beneficiary $beneficiary = null
    ): array {
        $nationalIdRule = Rule::unique(
            'beneficiaries',
            'national_id'
        );

        if ($beneficiary) {
            $nationalIdRule->ignore($beneficiary->id);
        }

        return $request->validate([
            'full_name' => [
                'required', 'string', 'max:255'
            ],

            'national_id' => [
                'nullable', 'string', 'max:50',
                $nationalIdRule,
            ],

            'gender' => [
                'required',
                Rule::in(['male', 'female']),
            ],

            'birth_date' => [
                'nullable', 'date', 'before_or_equal:today'
            ],

            'phone' => [
                'nullable', 'string', 'max:30'
            ],

            'address' => [
                'nullable', 'string', 'max:255'
            ],

            'marital_status' => [
                'nullable',
                Rule::in([
                    'single',
                    'married',
                    'divorced',
                    'widowed',
                ]),
            ],

            'notes' => [
                'nullable', 'string', 'max:5000'
            ],
        ]);
    }
    public function linkUser(
    Request $request,
    Beneficiary $beneficiary
) {
    Gate::authorize('beneficiaries.update');

    $data = $request->validate([
        'email' => ['required', 'email', 'exists:users,email'],
    ]);

    DB::transaction(function () use ($data, $beneficiary) {
        $user = User::where('email', $data['email'])
            ->lockForUpdate()
            ->firstOrFail();

        $record = Beneficiary::lockForUpdate()
            ->findOrFail($beneficiary->id);

        if (
            $record->user_id !== null ||
            Beneficiary::where('user_id', $user->id)->exists()
        ) {
            throw ValidationException::withMessages([
                'email' => __('portal.already_linked'),
            ]);
        }

        $record->user_id = $user->id;
        $record->save();
    }, 3);

    return back()->with('success', __('portal.linked'));
}
}