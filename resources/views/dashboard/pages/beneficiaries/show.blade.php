@extends('layouts.dashboard.index')

@section('title', __('website.beneficiary_details'))

@section('content')

@php
    $maritalStatuses = [
        'single' => __('website.single'),
        'married' => __('website.married'),
        'divorced' => __('website.divorced'),
        'widowed' => __('website.widowed'),
    ];
@endphp

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.beneficiary_details') }}</h3>
    </div>

    <div class="card-body">

        <h4>{{ $beneficiary->full_name }}</h4>

        <div class="table-responsive">
            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.full_name') }}</th>
                    <td>{{ $beneficiary->full_name }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.national_id_number') }}</th>
                    <td>{{ $beneficiary->national_id ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.gender') }}</th>
                    <td>
                        {{ $beneficiary->gender === 'male'
                            ? __('website.male')
                            : __('website.female') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.date_of_birth') }}</th>
                    <td>
                        {{ $beneficiary->birth_date?->format('Y-m-d') ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.phone_number') }}</th>
                    <td>{{ $beneficiary->phone ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.address') }}</th>
                    <td>{{ $beneficiary->address ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.marital_status') }}</th>
                    <td>
                        {{ $maritalStatuses[$beneficiary->marital_status] ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.status') }}</th>
                    <td>
                        {{ $beneficiary->is_active
                            ? __('website.active_2')
                            : __('website.inactive_2') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $beneficiary->notes ?? '—' }}</td>
                </tr>

            </table>s
        </div>
                        @can('family_members.view')
                    <a href="{{ route('dashboard.beneficiaries.family-members.index', $beneficiary) }}"
                    class="btn btn-info">
                        {{ __('website.manage_family_members') }}
                    </a>
                                        @endcan
                        @can('documents.view')
                            <a href="{{ route('dashboard.beneficiaries.documents.index', $beneficiary) }}"
                            class="btn btn-info">
                                {{ __('website.manage_documents') }}
                            </a>
                        @endcan
        @can('beneficiaries.update')
            <a href="{{ route('dashboard.beneficiaries.edit', $beneficiary) }}"
               class="btn btn-warning">
                {{ __('website.edit') }}
            </a>
        @endcan

        <a href="{{ route('dashboard.beneficiaries.index') }}"
           class="btn btn-secondary">
            {{ __('website.back_to_beneficiaries') }}
        </a>

    </div>
</div>

@canAbility('beneficiaries.update')

    <div class="card mt-3">
        <div class="card-header">
            <h3 class="card-title">
                {{ __('portal.link_account') }}
            </h3>
        </div>

        <div class="card-body">

            @if($beneficiary->user_id)

                <div class="alert alert-success">
                    {{ $beneficiary->user?->email }}
                </div>

            @else

                <form method="POST"
                      action="{{ route('dashboard.beneficiaries.link-user', $beneficiary) }}">

                    @csrf

                    <div class="form-group">
                        <label>{{ __('portal.email') }}</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>

                        @error('email')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ __('portal.link_account') }}
                    </button>

                </form>

            @endif

        </div>
    </div>

@endcanAbility

@endsection