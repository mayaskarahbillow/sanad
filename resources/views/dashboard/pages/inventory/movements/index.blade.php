@extends('layouts.dashboard.index')

@section('title', __('website.stock_movement_history'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            {{ __('website.stock_movement_history') }}
        </h3>

        @can('inventory.manage')

            <a href="{{ route('dashboard.stock-movements.create') }}"
               class="btn btn-primary">
                {{ __('website.record_stock_movement') }}
            </a>

        @endcan

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.stock-movements.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">

                <select name="type" class="form-control">

                    <option value="">
                        {{ __('website.all_movements') }}
                    </option>

                    <option value="in"
                        @selected(request('type') === 'in')>
                        {{ __('website.stock_in') }}
                    </option>

                    <option value="out"
                        @selected(request('type') === 'out')>
                        {{ __('website.stock_out') }}
                    </option>

                </select>

            </div>

            <div class="col-md-4 mb-2">

                <select name="warehouse_id" class="form-control">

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

            <div class="col-md-4 mb-2">

                <button type="submit" class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.stock-movements.index') }}"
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
                        <th>{{ __('website.warehouse') }}</th>
                        <th>{{ __('website.item') }}</th>
                        <th>{{ __('website.movement_type') }}</th>
                        <th>{{ __('website.quantity') }}</th>
                        <th>{{ __('website.related_donation') }}</th>
                        <th>{{ __('website.employee') }}</th>
                        <th>{{ __('website.movement_date') }}</th>
                        <th>{{ __('website.notes') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $movement)

                        <tr>

                            <td>{{ $movement->id }}</td>

                            <td>
                                {{ $movement->stock?->warehouse?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $movement->stock?->item?->name ?? '-' }}
                            </td>

                            <td>

                                @if($movement->type === 'in')

                                    <span class="badge bg-success text-white">
                                        {{ __('website.stock_in') }}
                                    </span>

                                @else

                                    <span class="badge bg-danger text-white">
                                        {{ __('website.stock_out') }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                <strong class="{{ $movement->type === 'in' ? 'text-success' : 'text-danger' }}">

                                    {{ $movement->type === 'in' ? '+' : '-' }}

                                    {{ $movement->quantity }}

                                    {{ $movement->stock?->item?->unit }}

                                </strong>

                            </td>

                            <td>

                                @can('donations.view')

                                    @if($movement->donation_id)

                                        <a href="{{ route('dashboard.donations.show', $movement->donation_id) }}">
                                            #{{ $movement->donation_id }}
                                        </a>

                                    @else
                                        -
                                    @endif

                                @else
                                    -
                                @endcan

                            </td>

                            <td>
                                {{ $movement->creator?->name ?? $movement->created_by }}
                            </td>

                            <td>
                                {{ $movement->movement_date?->format('Y-m-d') }}
                            </td>

                            <td>{{ $movement->notes ?? '-' }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                {{ __('website.no_stock_movements_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $movements->links() }}

    </div>

</div>

@endsection