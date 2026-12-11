@extends('layouts.dashboard.index')

@section('title', __('website.manage_aid_requests'))

@section('content')

@php
    $statusLabels = [
        'pending' => __('website.under_review'),
        'approved' => __('website.approved'),
        'rejected' => __('website.rejected'),
    ];

    $priorityLabels = [
        'low' => __('website.low'),
        'normal' => __('website.normal'),
        'high' => __('website.high'),
        'urgent' => __('website.urgent'),
    ];
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.manage_aid_requests') }}
        </h3>

        @can('aid_requests.create')
            <a href="{{ route('dashboard.aid-requests.create') }}"
               class="btn btn-primary">
                {{ __('website.add_aid_request') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.aid-requests.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">
                <input type="text"
                       name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('website.search_by_request_title_or_beneficiary_name') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">

                    <option value="">
                        {{ __('website.all_statuses') }}
                    </option>

                    @foreach($statuses as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ $statusLabels[$status] }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select name="priority" class="form-control">

                    <option value="">
                        {{ __('website.all_priorities') }}
                    </option>

                    @foreach($priorities as $priority)
                        <option value="{{ $priority }}"
                            @selected(request('priority') === $priority)>
                            {{ $priorityLabels[$priority] }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button type="submit"
                        class="btn btn-primary">
                    {{ __('website.search_2') }}
                </button>

                <a href="{{ route('dashboard.aid-requests.index') }}"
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
                        <th>{{ __('website.request_title') }}</th>
                        <th>{{ __('website.beneficiary') }}</th>
                        <th>{{ __('website.project') }}</th>
                        <th>{{ __('website.request_date') }}</th>
                        <th>{{ __('website.priority') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($aidRequests as $aidRequest)

                        <tr>
                            <td>{{ $aidRequest->id }}</td>

                            <td>{{ $aidRequest->title }}</td>

                            <td>
                                {{ $aidRequest->beneficiary?->full_name ?? '—' }}
                            </td>

                            <td>
                                {{ app()->getLocale() === 'en'
                                    ? ($aidRequest->project?->name_en ?? $aidRequest->project?->name_ar ?? '—')
                                    : ($aidRequest->project?->name_ar ?? '—') }}
                            </td>

                            <td>
                                {{ $aidRequest->request_date?->format('Y-m-d') }}
                            </td>

                            <td>
                                {{ $priorityLabels[$aidRequest->priority] ?? __('website.unspecified') }}
                            </td>

                            <td>
                                {{ $statusLabels[$aidRequest->status] ?? __('website.unspecified') }}
                            </td>

                            <td>

                                <a href="{{ route('dashboard.aid-requests.show', $aidRequest) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    {{ __('website.details') }}
                                </a>

                                @can('aid_requests.update')
                                    @if($aidRequest->status === 'pending')

                                        <a href="{{ route('dashboard.aid-requests.edit', $aidRequest) }}"
                                           class="btn btn-warning btn-sm mb-1">
                                            {{ __('website.edit') }}
                                        </a>

                                    @endif
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                {{ __('website.no_aid_requests') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $aidRequests->links() }}

    </div>
</div>

@endsection