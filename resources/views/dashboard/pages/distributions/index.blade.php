@extends('layouts.dashboard.index')

@section('title', __('website.aid_distribution'))

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h3 class="card-title mb-0">
            {{ __('website.aid_distribution') }}
        </h3>

        @canAbility('distributions.create')
            <a href="{{ route('dashboard.distributions.create') }}"
               class="btn btn-primary">
                {{ __('website.add_distribution') }}
            </a>
        @endcanAbility

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="GET"
              action="{{ route('dashboard.distributions.index') }}"
              class="row mb-3">

            <div class="col-md-6 mb-3">

                <label>{{ __('website.search') }}</label>

                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_by_beneficiary_name_or_request_title') }}">

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.warehouse') }}</label>

                <select name="warehouse_id"
                        class="form-control">

                    <option value="">
                        {{ __('website.all_warehouses') }}
                    </option>

                    @foreach($warehouses as $warehouse)

                        <option value="{{ $warehouse->id }}"
                            @selected(request('warehouse_id') == $warehouse->id)>

                            {{ $warehouse->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.from_date') }}</label>

                <input type="date"
                       name="date_from"
                       class="form-control"
                       value="{{ request('date_from') }}">

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.to_date') }}</label>

                <input type="date"
                       name="date_to"
                       class="form-control"
                       value="{{ request('date_to') }}">

            </div>

            <div class="col-md-12 mb-3">

                <button type="submit"
                        class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.distributions.index') }}"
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
                        <th>{{ __('website.beneficiary') }}</th>
                        <th>{{ __('website.aid_request') }}</th>
                        <th>{{ __('website.project') }}</th>
                        <th>{{ __('website.warehouse') }}</th>
                        <th>{{ __('website.number_of_items') }}</th>
                        <th>{{ __('website.distribution_date') }}</th>
                        <th>{{ __('website.employee') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($distributions as $distribution)

                        <tr>

                            <td>{{ $distribution->id }}</td>

                            <td>
                                {{ $distribution->aidRequest?->beneficiary?->full_name ?? '-' }}
                            </td>

                            <td>
                                {{ $distribution->aidRequest?->title ?? '-' }}
                            </td>

                            <td>
                                {{ (app()->getLocale() === 'ar'
                                    ? $distribution->aidRequest?->project?->name_ar
                                    : $distribution->aidRequest?->project?->name_en) ?? '-' }}
                            </td>

                            <td>
                                {{ $distribution->warehouse?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $distribution->items_count }}
                            </td>

                            <td>
                                {{ $distribution->distribution_date?->format('Y-m-d') }}
                            </td>

                            <td>
                                {{ $distribution->creator?->name ?? '-' }}
                            </td>

                            <td>

                                <span class="badge bg-success text-white">
                                    {{ __('website.distributed') }}
                                </span>

                            </td>

                            <td>

                                <a href="{{ route('dashboard.distributions.show', $distribution) }}"
                                   class="btn btn-info btn-sm">

                                    {{ __('website.view') }}

                                </a>

                                @canAbility('distributions.update')

                                    <a href="{{ route('dashboard.distributions.edit', $distribution) }}"
                                       class="btn btn-warning btn-sm">

                                        {{ __('website.edit_notes') }}

                                    </a>

                                @endcanAbility

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="10"
                                class="text-center">

                                {{ __('website.no_distributions_found') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $distributions->links() }}

    </div>

</div>

@endsection