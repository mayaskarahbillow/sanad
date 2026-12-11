@extends('layouts.dashboard.index')

@section('title', __('website.aid_request_details'))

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
            {{ __('website.aid_request_details') }}
        </h3>
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <h4>{{ $aidRequest->title }}</h4>

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('website.request_number') }}</th>
                    <td>{{ $aidRequest->id }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.beneficiary') }}</th>
                    <td>
                        {{ $aidRequest->beneficiary?->full_name ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.project') }}</th>
                    <td>
                        {{ app()->getLocale() === 'en'
                            ? ($aidRequest->project?->name_en ?? $aidRequest->project?->name_ar ?? '—')
                            : ($aidRequest->project?->name_ar ?? '—') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.request_title') }}</th>
                    <td>{{ $aidRequest->title }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.details_of_requested_assistance') }}</th>
                    <td>{{ $aidRequest->description }}</td>
                </tr>

                <tr>
                    <th>{{ __('website.request_date') }}</th>
                    <td>
                        {{ $aidRequest->request_date?->format('Y-m-d') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.priority') }}</th>
                    <td>
                        {{ $priorityLabels[$aidRequest->priority] ?? __('website.unspecified') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.request_status') }}</th>
                    <td>
                        {{ $statusLabels[$aidRequest->status] ?? __('website.unspecified') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.created_by') }}</th>
                    <td>
                        {{ $aidRequest->creator?->name ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('website.notes') }}</th>
                    <td>{{ $aidRequest->notes ?? '—' }}</td>
                </tr>

                @if($aidRequest->status !== 'pending')

                    <tr>
                        <th>{{ __('website.reviewed_by') }}</th>
                        <td>
                            {{ $aidRequest->reviewer?->name ?? '—' }}
                        </td>
                    </tr>

                    <tr>
                        <th>{{ __('website.decision_date') }}</th>
                        <td>
                            {{ $aidRequest->reviewed_at?->format('Y-m-d H:i') ?? '—' }}
                        </td>
                    </tr>

                @endif

                @if($aidRequest->status === 'rejected')

                    <tr>
                        <th>{{ __('website.reason_for_rejection') }}</th>
                        <td>{{ $aidRequest->rejection_reason }}</td>
                    </tr>

                @endif

            </table>

        </div>

        @if($aidRequest->status === 'pending')

            @can('aid_requests.approve')

                <form method="POST"
                      class="mb-3"
                      action="{{ route('dashboard.aid-requests.approve', $aidRequest) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success"
                            data-confirm="{{ __('website.are_you_sure_you_want_to_approve_this_request') }}"
                            onclick="return confirm(this.dataset.confirm)">
                        {{ __('website.approve_request') }}
                    </button>

                </form>

            @endcan

            @can('aid_requests.reject')

                <form method="POST"
                      class="mb-3"
                      action="{{ route('dashboard.aid-requests.reject', $aidRequest) }}">

                    @csrf
                    @method('PATCH')

                    <div class="form-group mb-3">

                        <label>{{ __('website.reason_for_rejection') }}</label>

                        <textarea name="rejection_reason"
                                  class="form-control"
                                  rows="4"
                                  maxlength="5000"
                                  required>{{ old('rejection_reason') }}</textarea>

                        @error('rejection_reason')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                    <button type="submit"
                            class="btn btn-danger"
                            data-confirm="{{ __('website.are_you_sure_you_want_to_reject_this_request') }}"
                            onclick="return confirm(this.dataset.confirm)">
                        {{ __('website.reject_request') }}
                    </button>

                </form>

            @endcan

            @can('aid_requests.update')

                <a href="{{ route('dashboard.aid-requests.edit', $aidRequest) }}"
                   class="btn btn-warning">
                    {{ __('website.edit') }}
                </a>

            @endcan

        @endif

        <a href="{{ route('dashboard.aid-requests.index') }}"
           class="btn btn-secondary">
            {{ __('website.back_to_aid_requests') }}
        </a>

    </div>

</div>

@endsection