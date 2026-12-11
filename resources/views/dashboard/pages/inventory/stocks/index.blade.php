@extends('layouts.dashboard.index')

@section('title', __('website.warehouse_stock_balances'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.warehouse_stock_balances') }}</h3>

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
              action="{{ route('dashboard.warehouse-stocks.index') }}"
              class="row mb-3">

            <div class="col-md-5 mb-2">
                <input type="text" name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_items') }}">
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

            <div class="col-md-3 mb-2">

                <button type="submit" class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.warehouse-stocks.index') }}"
                   class="btn btn-secondary">
                    {{ __('website.reset') }}
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.warehouse') }}</th>
                        <th>{{ __('website.item_code') }}</th>
                        <th>{{ __('website.item_name') }}</th>
                        <th>{{ __('website.available_quantity') }}</th>
                        <th>{{ __('website.unit') }}</th>
                        <th>{{ __('آخر تعديل') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($stocks as $stock)

                        <tr>

                            <td>{{ $stock->warehouse?->name ?? '-' }}</td>
                            <td>{{ $stock->item?->code ?? '-' }}</td>
                            <td>{{ $stock->item?->name ?? '-' }}</td>

                            <td>
                                <strong>{{ $stock->quantity }}</strong>
                            </td>

                            <td>{{ $stock->item?->unit ?? '-' }}</td>

                            <td>
                                {{ $stock->updated_at?->format('Y-m-d H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                {{ __('website.no_stock_balances_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $stocks->links() }}

    </div>

</div>

@endsection