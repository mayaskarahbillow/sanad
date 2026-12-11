<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class FamilyMemberController extends Controller
{
    public function index(Beneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.view');

        $familyMembers = $beneficiary->familyMembers()
            ->latest()
            ->paginate(10);

        return view(
            'dashboard.pages.family-members.index',
            compact('beneficiary', 'familyMembers')
        );
    }

    public function create(Beneficiary $beneficiary)
    {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.create');

        return view(
            'dashboard.pages.family-members.create',
            compact('beneficiary')
        );
    }

    public function store(
        Request $request,
        Beneficiary $beneficiary
    ) {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.create');

        $beneficiary->familyMembers()->create(
            $this->validatedData($request)
        );

        return redirect()
            ->route(
                'dashboard.beneficiaries.family-members.index',
                $beneficiary
            )
            ->with('success', __('website.family_member_added_successfully'));
    }

    public function edit(
        Beneficiary $beneficiary,
        FamilyMember $familyMember
    ) {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.update');

        abort_unless(
            $familyMember->beneficiary_id == $beneficiary->id,
            404
        );

        return view(
            'dashboard.pages.family-members.edit',
            compact('beneficiary', 'familyMember')
        );
    }

    public function update(
        Request $request,
        Beneficiary $beneficiary,
        FamilyMember $familyMember
    ) {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.update');

        abort_unless(
            $familyMember->beneficiary_id == $beneficiary->id,
            404
        );

        $familyMember->update(
            $this->validatedData($request)
        );

        return redirect()
            ->route(
                'dashboard.beneficiaries.family-members.index',
                $beneficiary
            )
            ->with('success', __('website.family_member_details_updated_successfully'));
    }

    public function destroy(
        Beneficiary $beneficiary,
        FamilyMember $familyMember
    ) {
        Gate::authorize('beneficiaries.view');
        Gate::authorize('family_members.delete');

        abort_unless(
            $familyMember->beneficiary_id == $beneficiary->id,
            404
        );

        $familyMember->delete();

        return redirect()
            ->route(
                'dashboard.beneficiaries.family-members.index',
                $beneficiary
            )
            ->with('success', __('website.family_member_deleted_successfully'));
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'relationship' => [
                'required',
                Rule::in([
                    'husband',
                    'wife',
                    'son',
                    'daughter',
                    'father',
                    'mother',
                    'brother',
                    'sister',
                    'other',
                ]),
            ],

            'gender' => [
                'required',
                Rule::in(['male', 'female']),
            ],

            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);
    }
}