@extends('layouts.dashboard.index')

@section('title', __('website.donation_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.donation_details') }}</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.donor') }}</th>
                    <td>{{ $donation->donor?->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.project') }}</th>
                    <td>
                        {{ (app()->getLocale() === 'ar'
    ? $donation->project?->name_ar
    : $donation->project?->name_en) ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.donation_type') }}</th>
                    <td>
                        {{ $donation->type === 'cash'
                            ? __('website.cash')
                            : __('website.in_kind') }}
                    </td>
                </tr>

                @if($donation->type === 'cash')

                    <tr>
                        <th>{{ __('website.amount') }}</th>
                        <td>{{ $donation->amount }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('website.currency') }}</th>
                        <td>{{ $donation->currency }}</td>
                    </tr>

                @else

                    <tr>
                        <th>{{ __('website.item_name') }}</th>
                        <td>{{ $donation->item_name }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('website.quantity') }}</th>
                        <td>{{ $donation->quantity }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('website.unit') }}</th>
                        <td>{{ $donation->unit }}</td>
                    </tr>

                @endif

                <tr>
                    <th>{{ __('website.donation_date') }}</th>
                    <td>
                        {{ $donation->donation_date?->format('Y-m-d') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $donation->notes ?? '-' }}</td>
                </tr>

            </table>

        </div>

        @can('donations.update')

            <a href="{{ route('dashboard.donations.edit', $donation) }}"
               class="btn btn-warning">
                {{ __('website.edit') }}
            </a>

        @endcan

        <a href="{{ route('dashboard.donations.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection