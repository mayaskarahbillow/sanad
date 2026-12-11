@extends('layouts.dashboard.index')

@section('title', __('website.manage_family_members'))

@section('content')

@php
    $relationships = [
        'husband' => __('website.husband'),
        'wife' => __('website.wife'),
        'son' => __('website.son'),
        'daughter' => __('website.daughter'),
        'father' => __('website.father'),
        'mother' => __('website.mother'),
        'brother' => __('website.brother'),
        'sister' => __('website.sister'),
        'other' => __('website.other'),
    ];
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.manage_family_members') }}
        </h3>

        @can('family_members.create')
            <a href="{{ route('dashboard.beneficiaries.family-members.create', $beneficiary) }}"
               class="btn btn-primary">
                {{ __('website.add_family_member') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <h4>
            {{ __('website.beneficiary') }}:
            {{ $beneficiary->full_name }}
        </h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.full_name') }}</th>
                        <th>{{ __('website.relationship') }}</th>
                        <th>{{ __('website.gender') }}</th>
                        <th>{{ __('website.date_of_birth') }}</th>
                        <th>{{ __('website.notes') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($familyMembers as $familyMember)

                        <tr>
                            <td>{{ $familyMember->full_name }}</td>

                            <td>
                                {{ $relationships[$familyMember->relationship] ?? __('website.unspecified') }}
                            </td>

                            <td>
                                {{ $familyMember->gender === 'male'
                                    ? __('website.male')
                                    : __('website.female') }}
                            </td>

                            <td>
                                {{ $familyMember->birth_date?->format('Y-m-d') ?? '—' }}
                            </td>

                            <td>{{ $familyMember->notes ?? '—' }}</td>

                            <td>

                                @can('family_members.update')
                                    <a href="{{ route('dashboard.beneficiaries.family-members.edit', [$beneficiary, $familyMember]) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        {{ __('website.edit') }}
                                    </a>
                                @endcan

                                @can('family_members.delete')
                                    <form method="POST"
                                          class="d-inline"
                                          action="{{ route('dashboard.beneficiaries.family-members.destroy', [$beneficiary, $familyMember]) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm mb-1"
                                                data-confirm="{{ __('website.are_you_sure_you_want_to_delete_this_family_member') }}"
                                                onclick="return confirm(this.dataset.confirm)">
                                            {{ __('website.delete') }}
                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                {{ __('website.no_family_members_registered') }}
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $familyMembers->links() }}

        <a href="{{ route('dashboard.beneficiaries.show', $beneficiary) }}"
           class="btn btn-secondary mt-3">
            {{ __('website.back_to_beneficiary_details') }}
        </a>

    </div>
</div>

@endsection