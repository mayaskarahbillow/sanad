@extends('layouts.dashboard.index')

@section('title', __('website.warehouse_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.warehouse_details') }}</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.warehouse_name') }}</th>
                    <td>{{ $warehouse->name }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.warehouse_location') }}</th>
                    <td>{{ $warehouse->location }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.warehouse_manager') }}</th>
                    <td>{{ $warehouse->manager_name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.phone_number') }}</th>
                    <td>{{ $warehouse->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $warehouse->notes ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.status') }}</th>
                    <td>
                        <span class="badge {{ $warehouse->is_active ? 'badge-success' : 'badge-secondary' }}">

                            {{ $warehouse->is_active
                                ? __('website.active_2')
                                : __('website.inactive_2') }}

                        </span>
                    </td>
                </tr>

                <tr>
                    <th>{{ __('تاريخ الإنشاء') }}</th>
                    <td>{{ $warehouse->created_at?->format('Y-m-d H:i') }}</td>
                </tr>

                <tr>
                    <th>{{ __('آخر تعديل') }}</th>
                    <td>{{ $warehouse->updated_at?->format('Y-m-d H:i') }}</td>
                </tr>

            </table>

        </div>

        @can('warehouses.update')

            <a href="{{ route('dashboard.warehouses.edit', $warehouse) }}"
               class="btn btn-warning">
                {{ __('website.edit') }}
            </a>

        @endcan

        <a href="{{ route('dashboard.warehouses.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection