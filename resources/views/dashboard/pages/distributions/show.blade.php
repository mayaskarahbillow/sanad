@extends('layouts.dashboard.index')

@section('title', __('website.distribution_details'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            {{ __('website.distribution_details') }}
            #{{ $distribution->id }}
        </h3>

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <div class="mb-4">

            <span class="badge bg-success text-white">
                {{ __('website.distributed') }}
            </span>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.beneficiary') }}:</strong>

                <p>
                    {{ $distribution->aidRequest?->beneficiary?->full_name ?? '-' }}
                </p>

            </div>

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.aid_request') }}:</strong>

                <p>
                    {{ $distribution->aidRequest?->title ?? '-' }}
                </p>

            </div>

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.project') }}:</strong>

                <p>
                    {{ (app()->getLocale() === 'ar'
                        ? $distribution->aidRequest?->project?->name_ar
                        : $distribution->aidRequest?->project?->name_en) ?? '-' }}
                </p>

            </div>

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.warehouse') }}:</strong>

                <p>
                    {{ $distribution->warehouse?->name ?? '-' }}
                </p>

            </div>

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.distribution_date') }}:</strong>

                <p>
                    {{ $distribution->distribution_date?->format('Y-m-d') }}
                </p>

            </div>

            <div class="col-md-6 mb-3">

                <strong>{{ __('website.employee') }}:</strong>

                <p>
                    {{ $distribution->creator?->name ?? '-' }}
                </p>

            </div>

        </div>

        <hr>

        <h4 class="mb-3">
            {{ __('website.distributed_items') }}
        </h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>{{ __('website.item') }}</th>
                        <th>{{ __('website.code') }}</th>
                        <th>{{ __('website.quantity') }}</th>
                        <th>{{ __('website.unit') }}</th>
                        <th>{{ __('website.stock_movement_id') }}</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($distribution->items as $row)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                               {{ $row->item?->getTranslation('name') ?? '-' }}
                            </td>

                            <td>
                                {{ $row->item?->code ?? '-' }}
                            </td>

                            <td>
                                {{ rtrim(rtrim($row->quantity, '0'), '.') }}
                            </td>

                            <td>
                                {{ $row->item?->unit ?? '-' }}
                            </td>

                            <td>
                                #{{ $row->stock_movement_id }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center">
                                {{ __('website.no_items_found') }}
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <hr>

        <div class="mb-4">

            <strong>{{ __('website.notes') }}:</strong>

            <p style="white-space: pre-wrap;">{{ $distribution->notes ?? '-' }}</p>

        </div>

        <div class="alert alert-success">

            {{ __('website.distribution_recorded_and_quantities_deducted_from_stock_successfully') }}

        </div>

        @canAbility('distributions.update')

            <a href="{{ route('dashboard.distributions.edit', $distribution) }}"
               class="btn btn-warning">

                {{ __('website.edit_notes') }}

            </a>

        @endcanAbility

        @canAbility('aid_requests.view')

            <a href="{{ route('dashboard.aid-requests.show', $distribution->aid_request_id) }}"
               class="btn btn-info">

                {{ __('website.view_aid_request') }}

            </a>

        @endcanAbility

        @canAbility('inventory.view')

            <a href="{{ route('dashboard.stock-movements.index') }}"
               class="btn btn-info">

                {{ __('website.stock_movement_history') }}

            </a>

        @endcanAbility

        <a href="{{ route('dashboard.distributions.index') }}"
           class="btn btn-secondary">

            {{ __('website.distribution_back') }}

        </a>

    </div>

</div>

@endsection