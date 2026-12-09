@extends('layouts.dashboard.index')

@section('title', __('تفاصيل طلب المساعدة'))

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
            {{ __('تفاصيل طلب المساعدة') }}
        </h3>
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <h4>{{ $aidRequest->title }}</h4>

        <div class="table-responsive">

            <table class="table table-bordered">

                <tr>
                    <th>{{ __('رقم الطلب') }}</th>
                    <td>{{ $aidRequest->id }}</td>
                </tr>

                <tr>
                    <th>{{ __('المستفيد') }}</th>
                    <td>
                        {{ $aidRequest->beneficiary?->full_name ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('المشروع') }}</th>
                    <td>
                        {{ app()->getLocale() === 'en'
                            ? ($aidRequest->project?->name_en ?? $aidRequest->project?->name_ar ?? '—')
                            : ($aidRequest->project?->name_ar ?? '—') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('عنوان الطلب') }}</th>
                    <td>{{ $aidRequest->title }}</td>
                </tr>

                <tr>
                    <th>{{ __('تفاصيل المساعدة المطلوبة') }}</th>
                    <td>{{ $aidRequest->description }}</td>
                </tr>

                <tr>
                    <th>{{ __('تاريخ الطلب') }}</th>
                    <td>
                        {{ $aidRequest->request_date?->format('Y-m-d') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الأولوية') }}</th>
                    <td>
                        {{ $priorityLabels[$aidRequest->priority] ?? __('غير محدد') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('حالة الطلب') }}</th>
                    <td>
                        {{ $statusLabels[$aidRequest->status] ?? __('غير محدد') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الموظف مسجل الطلب') }}</th>
                    <td>
                        {{ $aidRequest->creator?->name ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الملاحظات') }}</th>
                    <td>{{ $aidRequest->notes ?? '—' }}</td>
                </tr>

                @if($aidRequest->status !== 'pending')

                    <tr>
                        <th>{{ __('الموظف متخذ القرار') }}</th>
                        <td>
                            {{ $aidRequest->reviewer?->name ?? '—' }}
                        </td>
                    </tr>

                    <tr>
                        <th>{{ __('تاريخ اتخاذ القرار') }}</th>
                        <td>
                            {{ $aidRequest->reviewed_at?->format('Y-m-d H:i') ?? '—' }}
                        </td>
                    </tr>

                @endif

                @if($aidRequest->status === 'rejected')

                    <tr>
                        <th>{{ __('سبب الرفض') }}</th>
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
                            data-confirm="{{ __('هل أنت متأكد من قبول الطلب؟') }}"
                            onclick="return confirm(this.dataset.confirm)">
                        {{ __('قبول الطلب') }}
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

                        <label>{{ __('سبب الرفض') }}</label>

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
                            data-confirm="{{ __('هل أنت متأكد من رفض الطلب؟') }}"
                            onclick="return confirm(this.dataset.confirm)">
                        {{ __('رفض الطلب') }}
                    </button>

                </form>

            @endcan

            @can('aid_requests.update')

                <a href="{{ route('dashboard.aid-requests.edit', $aidRequest) }}"
                   class="btn btn-warning">
                    {{ __('تعديل') }}
                </a>

            @endcan

        @endif

        <a href="{{ route('dashboard.aid-requests.index') }}"
           class="btn btn-secondary">
            {{ __('العودة إلى طلبات المساعدات') }}
        </a>

    </div>

</div>

@endsection