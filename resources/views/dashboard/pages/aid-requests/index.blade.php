@extends('layouts.dashboard.index')

@section('title', __('إدارة طلبات المساعدات'))

@section('content')

@php
    $statusLabels = [
        'pending' => __('قيد المراجعة'),
        'approved' => __('مقبول'),
        'rejected' => __('مرفوض'),
    ];

    $priorityLabels = [
        'low' => __('منخفضة'),
        'normal' => __('عادية'),
        'high' => __('عالية'),
        'urgent' => __('عاجلة'),
    ];
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('إدارة طلبات المساعدات') }}
        </h3>

        @can('aid_requests.create')
            <a href="{{ route('dashboard.aid-requests.create') }}"
               class="btn btn-primary">
                {{ __('إضافة طلب مساعدة') }}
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
                       placeholder="{{ __('البحث بعنوان الطلب أو اسم المستفيد') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">

                    <option value="">
                        {{ __('جميع الحالات') }}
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
                        {{ __('جميع الأولويات') }}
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
                    {{ __('بحث') }}
                </button>

                <a href="{{ route('dashboard.aid-requests.index') }}"
                   class="btn btn-secondary">
                    {{ __('إعادة ضبط') }}
                </a>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('عنوان الطلب') }}</th>
                        <th>{{ __('المستفيد') }}</th>
                        <th>{{ __('المشروع') }}</th>
                        <th>{{ __('تاريخ الطلب') }}</th>
                        <th>{{ __('الأولوية') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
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
                                {{ $priorityLabels[$aidRequest->priority] ?? __('غير محدد') }}
                            </td>

                            <td>
                                {{ $statusLabels[$aidRequest->status] ?? __('غير محدد') }}
                            </td>

                            <td>

                                <a href="{{ route('dashboard.aid-requests.show', $aidRequest) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    {{ __('التفاصيل') }}
                                </a>

                                @can('aid_requests.update')
                                    @if($aidRequest->status === 'pending')

                                        <a href="{{ route('dashboard.aid-requests.edit', $aidRequest) }}"
                                           class="btn btn-warning btn-sm mb-1">
                                            {{ __('تعديل') }}
                                        </a>

                                    @endif
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                {{ __('لا توجد طلبات مساعدات') }}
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