@extends('layouts.dashboard.index')

@section('title', __('website.item_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.item_details') }}</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.item_name') }}</th>
                    <td>{{ $inventoryItem->name }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.item_code') }}</th>
                    <td>{{ $inventoryItem->code }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.unit') }}</th>
                    <td>{{ $inventoryItem->unit }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.minimum_stock_level') }}</th>
                    <td>{{ $inventoryItem->minimum_quantity }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.total_stock') }}</th>
                    <td>
                        {{ $inventoryItem->stocks->sum('quantity') }}
                        {{ $inventoryItem->unit }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.status') }}</th>
                    <td>
                        {{ $inventoryItem->is_active
                            ? __('website.active_2')
                            : __('website.inactive_2') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $inventoryItem->notes ?? '-' }}</td>
                </tr>

            </table>

        </div>

        <h4 class="mt-4">{{ __('website.warehouse_stock_balances') }}</h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.warehouse') }}</th>
                        <th>{{ __('website.quantity') }}</th>
                        <th>{{ __('website.unit') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inventoryItem->stocks as $stock)

                        <tr>
                            <td>{{ $stock->warehouse?->name ?? '-' }}</td>
                            <td>{{ $stock->quantity }}</td>
                            <td>{{ $inventoryItem->unit }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                {{ __('website.no_stock_balances_for_this_item') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @can('inventory.manage')

            <a href="{{ route('dashboard.inventory-items.edit', $inventoryItem) }}"
               class="btn btn-warning">
                {{ __('website.edit') }}
            </a>

        @endcan

        <a href="{{ route('dashboard.inventory-items.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection