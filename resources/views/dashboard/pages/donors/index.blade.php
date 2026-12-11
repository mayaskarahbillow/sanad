@extends('layouts.dashboard.index')

@section('title', __('website.donor_management'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.donor_management') }}</h3>

        @can('donors.create')
            <a href="{{ route('dashboard.donors.create') }}"
               class="btn btn-primary">
                {{ __('website.add_donor') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.donors.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">
                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_for_a_donor') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="type" class="form-control">
                    <option value="">{{ __('website.all_types') }}</option>

                    <option value="individual"
                        @selected(request('type') === 'individual')>
                        {{ __('website.individual') }}
                    </option>

                    <option value="organization"
                        @selected(request('type') === 'organization')>
                        {{ __('website.organization') }}
                    </option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">{{ __('website.all_statuses') }}</option>

                    <option value="1"
                        @selected(request('status') === '1')>
                        {{ __('website.active_2') }}
                    </option>

                    <option value="0"
                        @selected(request('status') === '0')>
                        {{ __('website.inactive_2') }}
                    </option>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button type="submit" class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.donors.index') }}"
                   class="btn btn-secondary">
                    {{ __('website.reset') }}
                </a>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('website.donor_name') }}</th>
                        <th>{{ __('website.donor_type') }}</th>
                        <th>{{ __('website.phone_number') }}</th>
                        <th>{{ __('website.email') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($donors as $donor)

                        <tr>
                            <td>{{ $donor->id }}</td>

                            <td>{{ $donor->name }}</td>

                            <td>
                                {{ $donor->type === 'individual'
                                    ? __('website.individual')
                                    : __('website.organization') }}
                            </td>

                            <td>{{ $donor->phone ?? '-' }}</td>

                            <td>{{ $donor->email ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $donor->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $donor->is_active
                                        ? __('website.active_2')
                                        : __('website.inactive_2') }}
                                </span>
                            </td>

                            <td>

                                @can('donors.view')
                                    <a href="{{ route('dashboard.donors.show', $donor) }}"
                                       class="btn btn-info btn-sm">
                                        {{ __('website.view') }}
                                    </a>
                                @endcan

                                @can('donors.update')
                                    <a href="{{ route('dashboard.donors.edit', $donor) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('website.edit') }}
                                    </a>
                                @endcan

                                @can('donors.status')
                                    <form method="POST"
                                          action="{{ route('dashboard.donors.status', $donor) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $donor->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $donor->is_active ? 'btn-danger' : 'btn-success' }}">

                                            {{ $donor->is_active
                                                ? __('website.deactivate')
                                                : __('website.activate') }}

                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('website.no_donors_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $donors->links() }}

    </div>

</div>

@endsection