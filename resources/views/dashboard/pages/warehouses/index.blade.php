@extends('layouts.dashboard.index')

@section('title', __('website.warehouse_management'))

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">{{ __('website.warehouse_management') }}</h3>

        @can('warehouses.create')
            <a href="{{ route('dashboard.warehouses.create') }}"
               class="btn btn-primary">
                {{ __('website.add_warehouse') }}
            </a>
        @endcan

    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.warehouses.index') }}"
              class="row mb-3">

            <div class="col-md-5 mb-2">
                <input type="text" name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_warehouses') }}">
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

                <a href="{{ route('dashboard.warehouses.index') }}"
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
                        <th>{{ __('website.warehouse_name') }}</th>
                        <th>{{ __('website.warehouse_location') }}</th>
                        <th>{{ __('website.warehouse_manager') }}</th>
                        <th>{{ __('website.phone_number') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($warehouses as $warehouse)

                        <tr>

                            <td>{{ $warehouse->id }}</td>
                            <td>{{ $warehouse->name }}</td>
                            <td>{{ $warehouse->location }}</td>
                            <td>{{ $warehouse->manager_name ?? '-' }}</td>
                            <td>{{ $warehouse->phone ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $warehouse->is_active ? 'badge-success' : 'badge-secondary' }}">

                                    {{ $warehouse->is_active
                                        ? __('website.active_2')
                                        : __('website.inactive_2') }}

                                </span>
                            </td>

                            <td>

                                @can('warehouses.view')
                                    <a href="{{ route('dashboard.warehouses.show', $warehouse) }}"
                                       class="btn btn-info btn-sm">
                                        {{ __('website.view') }}
                                    </a>
                                @endcan

                                @can('warehouses.update')
                                    <a href="{{ route('dashboard.warehouses.edit', $warehouse) }}"
                                       class="btn btn-warning btn-sm">
                                        {{ __('website.edit') }}
                                    </a>
                                @endcan

                                @can('warehouses.status')

                                    <form method="POST"
                                          action="{{ route('dashboard.warehouses.status', $warehouse) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="is_active"
                                               value="{{ $warehouse->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                                class="btn btn-sm {{ $warehouse->is_active ? 'btn-danger' : 'btn-success' }}">

                                            {{ $warehouse->is_active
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
                                {{ __('website.no_warehouses_found') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $warehouses->links() }}

    </div>

</div>

@endsection