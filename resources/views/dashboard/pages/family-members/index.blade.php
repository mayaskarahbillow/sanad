@extends('layouts.dashboard.index')

@section('title', __('إدارة أفراد الأسرة'))

@section('content')

@php
    $relationships = [
        'husband' => __('زوج'),
        'wife' => __('زوجة'),
        'son' => __('ابن'),
        'daughter' => __('ابنة'),
        'father' => __('أب'),
        'mother' => __('أم'),
        'brother' => __('أخ'),
        'sister' => __('أخت'),
        'other' => __('أخرى'),
    ];
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('إدارة أفراد الأسرة') }}
        </h3>

        @can('family_members.create')
            <a href="{{ route('dashboard.beneficiaries.family-members.create', $beneficiary) }}"
               class="btn btn-primary">
                {{ __('إضافة فرد للأسرة') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <h4>
            {{ __('المستفيد') }}:
            {{ $beneficiary->full_name }}
        </h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('الاسم الكامل') }}</th>
                        <th>{{ __('صلة القرابة') }}</th>
                        <th>{{ __('الجنس') }}</th>
                        <th>{{ __('تاريخ الميلاد') }}</th>
                        <th>{{ __('الملاحظات') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($familyMembers as $familyMember)

                        <tr>
                            <td>{{ $familyMember->full_name }}</td>

                            <td>
                                {{ $relationships[$familyMember->relationship] ?? __('غير محدد') }}
                            </td>

                            <td>
                                {{ $familyMember->gender === 'male'
                                    ? __('ذكر')
                                    : __('أنثى') }}
                            </td>

                            <td>
                                {{ $familyMember->birth_date?->format('Y-m-d') ?? '—' }}
                            </td>

                            <td>{{ $familyMember->notes ?? '—' }}</td>

                            <td>

                                @can('family_members.update')
                                    <a href="{{ route('dashboard.beneficiaries.family-members.edit', [$beneficiary, $familyMember]) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        {{ __('تعديل') }}
                                    </a>
                                @endcan

                                @can('family_members.delete')
                                    <form method="POST"
                                          class="d-inline"
                                          action="{{ route('dashboard.beneficiaries.family-members.destroy', [$beneficiary, $familyMember]) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm mb-1"
                                                data-confirm="{{ __('هل أنت متأكد من حذف فرد الأسرة؟') }}"
                                                onclick="return confirm(this.dataset.confirm)">
                                            {{ __('حذف') }}
                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                {{ __('لا يوجد أفراد أسرة مسجلون') }}
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{ $familyMembers->links() }}

        <a href="{{ route('dashboard.beneficiaries.show', $beneficiary) }}"
           class="btn btn-secondary mt-3">
            {{ __('العودة إلى تفاصيل المستفيد') }}
        </a>

    </div>
</div>

@endsection