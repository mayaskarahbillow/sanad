@extends('layouts.dashboard.index')

@section('title', __('website.reports'))

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">

        <h3 class="card-title mb-0">
            {{ __('website.reports') }}
        </h3>

        @canAbility('reports.export')

            <a href="{{ route('dashboard.reports.export', $filters) }}"
               class="btn btn-success">

                {{ __('website.report_export') }}

            </a>

        @endcanAbility

    </div>

    <div class="card-body">

        @if($errors->any())

            <div class="alert alert-danger">

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif

        <form method="GET"
              action="{{ route('dashboard.reports.index') }}"
              class="row mb-3">

            <div class="col-md-6 mb-3">

                <label>{{ __('website.report_from') }}</label>

                <input type="date"
                       name="date_from"
                       class="form-control"
                       value="{{ $filters['date_from'] ?? '' }}">

            </div>

            <div class="col-md-6 mb-3">

                <label>{{ __('website.report_to') }}</label>

                <input type="date"
                       name="date_to"
                       class="form-control"
                       value="{{ $filters['date_to'] ?? '' }}">

            </div>

            <div class="col-md-12">

                <button type="submit"
                        class="btn btn-primary">

                    {{ __('website.report_filter') }}

                </button>

                <a href="{{ route('dashboard.reports.index') }}"
                   class="btn btn-secondary">

                    {{ __('website.report_reset') }}

                </a>

            </div>

        </form>

        <div class="alert alert-info">

            {{ __('website.report_period_notice') }}

        </div>

    </div>

</div>

{{-- General Statistics --}}

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            {{ __('website.report_statistics') }}
        </h3>

    </div>

    <div class="card-body">

        <div class="row">

            @foreach($statistics as $key => $value)

                <div class="col-xl-3 col-md-6 mb-3">

                    <div class="card h-100">

                        <div class="card-body text-center">

                            <h6 class="text-muted">

                                {{ __('website.' . $key) }}

                            </h6>

                            <h2 class="mb-0">

                                {{ number_format($value) }}

                            </h2>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>

{{-- Financial Donations --}}

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            {{ __('website.report_financial_donations') }}

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>{{ __('website.report_currency') }}</th>

                        <th>{{ __('website.report_amount') }}</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($financialDonations as $donation)

                        <tr>

                            <td>{{ $donation->currency ?? '-' }}</td>

                            <td>
                                {{ number_format($donation->total, 2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="2" class="text-center">

                                {{ __('website.report_no_data') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- Distributed Items --}}

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            {{ __('website.report_distributed_items') }}

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>{{ __('website.report_item') }}</th>

                        <th>{{ __('website.report_quantity') }}</th>

                        <th>{{ __('website.report_unit') }}</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($distributedItems as $row)

                        <tr>

                            <td>
                                {{ $row->item?->getTranslation('name') ?? '-' }}
                            </td>

                            <td>

                                {{ rtrim(rtrim(number_format($row->total_quantity, 3, '.', ''), '0'), '.') }}

                            </td>

                            <td>
                                {{ $row->item?->unit ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3" class="text-center">

                                {{ __('website.report_no_data') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- Current Stock Balances --}}

<div class="card">

    <div class="card-header">

        <h3 class="card-title">

            {{ __('website.report_current_stock') }}

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>{{ __('website.report_warehouse') }}</th>

                        <th>{{ __('website.report_item') }}</th>

                        <th>{{ __('website.report_quantity') }}</th>

                        <th>{{ __('website.report_unit') }}</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($stocks as $stock)

                        <tr>

                            <td>
                                {{ $stock->warehouse?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $stock->item?->getTranslation('name') ?? '-' }}
                            </td>

                            <td>

                                <span class="badge {{ $stock->quantity <= ($stock->item?->minimum_quantity ?? 0) ? 'bg-danger' : 'bg-success' }} text-white">

                                    {{ rtrim(rtrim($stock->quantity, '0'), '.') }}

                                </span>

                            </td>

                            <td>
                                {{ $stock->item?->unit ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center">

                                {{ __('website.report_no_data') }}

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection