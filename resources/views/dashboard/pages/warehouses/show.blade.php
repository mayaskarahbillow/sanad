@extends('layouts.dashboard.index')

@section('title', __('تفاصيل المستودع'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('تفاصيل المستودع') }}</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('اسم المستودع') }}</th>
                    <td>{{ $warehouse->name }}</td>
                </tr>

                <tr>
                    <th>{{ __('موقع المستودع') }}</th>
                    <td>{{ $warehouse->location }}</td>
                </tr>

                <tr>
                    <th>{{ __('مسؤول المستودع') }}</th>
                    <td>{{ $warehouse->manager_name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('رقم الهاتف') }}</th>
                    <td>{{ $warehouse->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('الملاحظات') }}</th>
                    <td>{{ $warehouse->notes ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('الحالة') }}</th>
                    <td>
                        <span class="badge {{ $warehouse->is_active ? 'badge-success' : 'badge-secondary' }}">

                            {{ $warehouse->is_active
                                ? __('فعال')
                                : __('غير فعال') }}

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
                {{ __('تعديل') }}
            </a>

        @endcan

        <a href="{{ route('dashboard.warehouses.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection