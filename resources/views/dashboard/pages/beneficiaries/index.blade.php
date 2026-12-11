@extends('layouts.dashboard.index')

@section('title', __('website.manage_beneficiaries'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('website.manage_beneficiaries') }}</h3>

        @can('beneficiaries.create')
            <a href="{{ route('dashboard.beneficiaries.create') }}"
               class="btn btn-primary">
                {{ __('website.add_beneficiary') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.beneficiaries.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">
                <input type="text" name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_by_name_or_phone_number') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="gender" class="form-control">
                    <option value="">{{ __('website.all_2') }}</option>
                    <option value="male" @selected(request('gender') === 'male')>
                        {{ __('website.male') }}
                    </option>
                    <option value="female" @selected(request('gender') === 'female')>
                        {{ __('website.female') }}
                    </option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">{{ __('website.all_statuses') }}</option>
                    <option value="1" @selected(request('status') === '1')>
                        {{ __('website.active_2') }}
                    </option>
                    <option value="0" @selected(request('status') === '0')>
                        {{ __('website.inactive_2') }}
                    </option>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('website.full_name') }}</th>
                        <th>{{ __('website.gender') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($beneficiaries as $beneficiary)
                        <tr>
                            <td>{{ $beneficiary->id }}</td>
                            <td>{{ $beneficiary->full_name }}</td>

                            <td>
                                {{ $beneficiary->gender === 'male'
                                    ? __('website.male')
                                    : __('website.female') }}
                            </td>

                            <td>
                                {{ $beneficiary->is_active
                                    ? __('website.active_2')
                                    : __('website.inactive_2') }}
                            </td>

                            <td>
                                @can('beneficiaries.view')
                                    <a href="{{ route('dashboard.beneficiaries.show', $beneficiary) }}"
                                       class="btn btn-info btn-sm mb-1">
                                        {{ __('website.details') }}
                                    </a>
                                @endcan

                                @can('beneficiaries.update')
                                    <a href="{{ route('dashboard.beneficiaries.edit', $beneficiary) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        {{ __('website.edit') }}
                                    </a>
                                @endcan

                                @can('beneficiaries.status')
                                    <form method="POST"
                                          class="d-inline"
                                          action="{{ route('dashboard.beneficiaries.status', $beneficiary) }}">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="is_active"
                                               value="{{ $beneficiary->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-secondary btn-sm mb-1">
                                            {{ $beneficiary->is_active
                                                ? __('website.deactivate')
                                                : __('website.activate') }}
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                {{ __('website.no_beneficiaries') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $beneficiaries->links() }}

    </div>
</div>

@endsection