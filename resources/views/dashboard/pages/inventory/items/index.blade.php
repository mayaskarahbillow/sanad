@extends('layouts.dashboard.index')

@section('title', __('website.inventory_items'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">{{ __('website.inventory_items') }}</h3>

        @can('inventory.manage')
            <a href="{{ route('dashboard.inventory-items.create') }}"
               class="btn btn-primary">
                {{ __('website.add_item') }}
            </a>
        @endcan

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        @error('is_active')
            <div class="alert alert-danger">
                {{ $message }}
            </div>
        @enderror

        <form method="GET"
              action="{{ route('dashboard.inventory-items.index') }}"
              class="row mb-3">

            <div class="col-md-5 mb-2">
                <input type="text" name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_items') }}">
            </div>

            <div class="col-md-4 mb-2">

                <select name="status" class="form-control">

                    <option value="">
                        {{ __('website.all_statuses') }}
                    </option>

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

            <div class="col-md-3 mb-2">

                <button type="submit" class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.inventory-items.index') }}"
                   class="btn btn-secondary">
                    {{ __('website.reset') }}
                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.item_code') }}</th>
                        <th>{{ __('website.item_name') }}</th>
                        <th>{{ __('website.unit') }}</th>
                        <th>{{ __('website.total_stock') }}</th>
                        <th>{{ __('website.minimum_stock_level') }}</th>
                        <th>{{ __('website.stock_status') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($items as $item)

                        @php
                            $total = $item->total_quantity ?? 0;
                        @endphp

                        <tr>

                            <td>{{ $item->code }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->unit }}</td>
                            <td>{{ $total }}</td>
                            <td>{{ $item->minimum_quantity }}</td>

                            <td>

                                @if($total == 0)

                                    <span class="badge bg-danger text-white">
                                        {{ __('website.out_of_stock') }}
                                    </span>

                                @elseif($total <= $item->minimum_quantity)

                                    <span class="badge bg-warning text-dark">
                                        {{ __('website.low_stock') }}
                                    </span>

                                @else

                                    <span class="badge bg-success text-white">
                                        {{ __('website.sufficient_stock') }}
                                    </span>

                                @endif

                            </td>

                            <td>
                                <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }} text-white">

                                    {{ $item->is_active
                                        ? __('website.active_2')
                                        : __('website.inactive_2') }}

                                </span>
                            </td>

                            <td>

                                <a href="{{ route('dashboard.inventory-items.show', $item) }}"
                                   class="btn btn-info btn-sm">
                                    {{ __('website.view') }}
                                </a>

                                @can('inventory.manage')

                                    <a href="{{ route('dashboard.inventory-items.edit', $item) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('website.edit') }}
                                    </a>

                                    <form method="POST"
                                          action="{{ route('dashboard.inventory-items.status', $item) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $item->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $item->is_active ? 'btn-danger' : 'btn-success' }}">

                                            {{ $item->is_active
                                                ? __('website.deactivate')
                                                : __('website.activate') }}

                                        </button>

                                    </form>

                                @endcan

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                {{ __('website.no_items_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $items->links() }}

    </div>

</div>

@endsection