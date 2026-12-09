@extends('layouts.dashboard.index')

@section('title', __('تفاصيل المستفيد'))

@section('content')

@php
    $maritalStatuses = [
        'single' => __('أعزب'),
        'married' => __('متزوج'),
        'divorced' => __('مطلق'),
        'widowed' => __('أرمل'),
    ];
@endphp

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('تفاصيل المستفيد') }}</h3>
    </div>

    <div class="card-body">

        <h4>{{ $beneficiary->full_name }}</h4>

        <div class="table-responsive">
            <table class="table table-bordered">

                <tr>
                    <th>{{ __('الاسم الكامل') }}</th>
                    <td>{{ $beneficiary->full_name }}</td>
                </tr>

                <tr>
                    <th>{{ __('الرقم الوطني') }}</th>
                    <td>{{ $beneficiary->national_id ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('الجنس') }}</th>
                    <td>
                        {{ $beneficiary->gender === 'male'
                            ? __('ذكر')
                            : __('أنثى') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('تاريخ الميلاد') }}</th>
                    <td>
                        {{ $beneficiary->birth_date?->format('Y-m-d') ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('رقم الهاتف') }}</th>
                    <td>{{ $beneficiary->phone ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('العنوان') }}</th>
                    <td>{{ $beneficiary->address ?? '—' }}</td>
                </tr>

                <tr>
                    <th>{{ __('الحالة الاجتماعية') }}</th>
                    <td>
                        {{ $maritalStatuses[$beneficiary->marital_status] ?? '—' }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الحالة') }}</th>
                    <td>
                        {{ $beneficiary->is_active
                            ? __('فعال')
                            : __('غير فعال') }}
                    </td>
                </tr>

                <tr>
                    <th>{{ __('الملاحظات') }}</th>
                    <td>{{ $beneficiary->notes ?? '—' }}</td>
                </tr>

            </table>s
        </div>
                        @can('family_members.view')
                    <a href="{{ route('dashboard.beneficiaries.family-members.index', $beneficiary) }}"
                    class="btn btn-info">
                        {{ __('إدارة أفراد الأسرة') }}
                    </a>
                                        @endcan
                        @can('documents.view')
                            <a href="{{ route('dashboard.beneficiaries.documents.index', $beneficiary) }}"
                            class="btn btn-info">
                                {{ __('إدارة الوثائق') }}
                            </a>
                        @endcan
        @can('beneficiaries.update')
            <a href="{{ route('dashboard.beneficiaries.edit', $beneficiary) }}"
               class="btn btn-warning">
                {{ __('تعديل') }}
            </a>
        @endcan

        <a href="{{ route('dashboard.beneficiaries.index') }}"
           class="btn btn-secondary">
            {{ __('العودة إلى المستفيدين') }}
        </a>

    </div>
</div>

@endsection