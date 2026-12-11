@extends('layouts.dashboard.index')

@section('title', __('website.donation_management'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">{{ __('website.donation_management') }}</h3>

        @can('donations.create')
            <a href="{{ route('dashboard.donations.create') }}"
               class="btn btn-primary">
                {{ __('website.add_donation') }}
            </a>
        @endcan

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.donations.index') }}"
              class="row mb-3">

            <div class="col-md-5 mb-2">
                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_donations') }}">
            </div>

            <div class="col-md-4 mb-2">

                <select name="type" class="form-control">

                    <option value="">
                        {{ __('website.all_types') }}
                    </option>

                    <option value="cash"
                        @selected(request('type') === 'cash')>
                        {{ __('website.cash') }}
                    </option>

                    <option value="in_kind"
                        @selected(request('type') === 'in_kind')>
                        {{ __('website.in_kind') }}
                    </option>

                </select>

            </div>

            <div class="col-md-3 mb-2">

                <button class="btn btn-primary" type="submit">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.donations.index') }}"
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
                        <th>{{ __('website.donor') }}</th>
                        <th>{{ __('website.project') }}</th>
                        <th>{{ __('website.donation_type') }}</th>
                        <th>{{ __('website.donation_value') }}</th>
                        <th>{{ __('website.donation_date') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($donations as $donation)

                        <tr>

                            <td>{{ $donation->id }}</td>

                            <td>{{ $donation->donor?->name ?? '-' }}</td>

                            <td>
                                {{ (app()->getLocale() === 'ar'
    ? $donation->project?->name_ar
    : $donation->project?->name_en) ?? '-' }}
                            </td>

                            <td>
                                <span class="badge {{ $donation->type === 'cash' ? 'badge-success' : 'badge-info' }}">

                                    {{ $donation->type === 'cash'
                                        ? __('website.cash')
                                        : __('website.in_kind') }}

                                </span>
                            </td>

                            <td>

                                @if($donation->type === 'cash')

                                    {{ $donation->amount }}
                                    {{ $donation->currency }}

                                @else

                                    {{ $donation->item_name }}
                                    -
                                    {{ $donation->quantity }}
                                    {{ $donation->unit }}

                                @endif

                            </td>

                            <td>
                                {{ $donation->donation_date?->format('Y-m-d') }}
                            </td>

                            <td>

                                @can('donations.view')

                                    <a href="{{ route('dashboard.donations.show', $donation) }}"
                                       class="btn btn-info btn-sm">
                                        {{ __('website.view') }}
                                    </a>

                                @endcan

                                @can('donations.update')

                                    <a href="{{ route('dashboard.donations.edit', $donation) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('website.edit') }}
                                    </a>

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('website.no_donations_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $donations->links() }}

    </div>

</div>

@endsection