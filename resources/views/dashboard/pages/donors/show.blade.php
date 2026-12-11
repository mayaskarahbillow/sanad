@extends('layouts.dashboard.index')

@section('title', __('website.donor_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.donor_details') }}
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.donor_name') }}</th>
                    <td>{{ $donor->name }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.donor_type') }}</th>
                    <td>
                        {{ $donor->type === 'individual'
                            ? __('website.individual')
                            : __('website.organization') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.phone_number') }}</th>
                    <td>{{ $donor->phone ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.email') }}</th>
                    <td>{{ $donor->email ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.address') }}</th>
                    <td>{{ $donor->address ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $donor->notes ?? '-' }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.status') }}</th>
                    <td>
                        <span class="badge {{ $donor->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $donor->is_active
                                ? __('website.active_2')
                                : __('website.inactive_2') }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <th>{{ __('تاريخ الإنشاء') }}</th>
                    <td>
                        {{ $donor->created_at?->format('Y-m-d H:i') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('آخر تعديل') }}</th>
                    <td>
                        {{ $donor->updated_at?->format('Y-m-d H:i') }}
                    </td>
                </tr>

            </table>

        </div>

        @can('donors.update')
            <a href="{{ route('dashboard.donors.edit', $donor) }}"
               class="btn btn-warning">
                {{ __('website.edit') }}
            </a>
        @endcan

        <a href="{{ route('dashboard.donors.index') }}"
           class="btn btn-secondary">
            {{ __('رجوع') }}
        </a>

    </div>

</div>

@endsection