@extends('layouts.dashboard.index')

@section('title', __('إدارة الوثائق'))

@section('content')

@php
    $documentTypes = [
        'identity' => __('وثيقة هوية'),
        'family_record' => __('دفتر عائلة'),
        'medical' => __('وثيقة طبية'),
        'proof_of_residence' => __('إثبات إقامة'),
        'other' => __('أخرى'),
    ];
@endphp

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('إدارة الوثائق') }}
        </h3>

        @can('documents.create')
            <a href="{{ route('dashboard.beneficiaries.documents.create', $beneficiary) }}"
               class="btn btn-primary">
                {{ __('رفع وثيقة') }}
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
                        <th>{{ __('عنوان الوثيقة') }}</th>
                        <th>{{ __('نوع الوثيقة') }}</th>
                        <th>{{ __('حجم الملف') }}</th>
                        <th>{{ __('رفع بواسطة') }}</th>
                        <th>{{ __('تاريخ الرفع') }}</th>
                        <th>{{ __('الملاحظات') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($documents as $document)

                        <tr>
                            <td>{{ $document->title }}</td>

                            <td>
                                {{ $documentTypes[$document->document_type] ?? __('أخرى') }}
                            </td>

                            <td>
                                {{ number_format($document->file_size / 1024, 2) }}
                                {{ __('كيلوبايت') }}
                            </td>

                            <td>
                                {{ $document->uploader?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $document->created_at?->format('Y-m-d') }}
                            </td>

                            <td>
                                {{ $document->notes ?? '—' }}
                            </td>

                            <td>

                                @can('documents.download')
                                    <a href="{{ route('dashboard.beneficiaries.documents.download', [$beneficiary, $document]) }}"
                                       class="btn btn-info btn-sm mb-1">
                                        {{ __('تنزيل') }}
                                    </a>
                                @endcan

                                @can('documents.update')
                                    <a href="{{ route('dashboard.beneficiaries.documents.edit', [$beneficiary, $document]) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        {{ __('تعديل') }}
                                    </a>
                                @endcan

                                @can('documents.delete')
                                    <form method="POST"
                                          class="d-inline"
                                          action="{{ route('dashboard.beneficiaries.documents.destroy', [$beneficiary, $document]) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm mb-1"
                                                data-confirm="{{ __('هل أنت متأكد من حذف الوثيقة؟') }}"
                                                onclick="return confirm(this.dataset.confirm)">
                                            {{ __('حذف') }}
                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('لا توجد وثائق مسجلة') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $documents->links() }}

        <a href="{{ route('dashboard.beneficiaries.show', $beneficiary) }}"
           class="btn btn-secondary mt-3">
            {{ __('العودة إلى تفاصيل المستفيد') }}
        </a>

    </div>
</div>

@endsection
