@extends('layouts.dashboard.index')

@section('title', __('website.manage_documents'))

@section('content')

@php
    $documentTypes = [
        'identity' => __('وثيقة هوية'),
        'family_record' => __('website.family_register'),
        'medical' => __('وثيقة طبية'),
        'proof_of_residence' => __('website.proof_of_residence'),
        'other' => __('website.other'),
    ];
@endphp

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.manage_documents') }}
        </h3>

        @can('documents.create')
            <a href="{{ route('dashboard.beneficiaries.documents.create', $beneficiary) }}"
               class="btn btn-primary">
                {{ __('website.upload_document') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <h4>
            {{ __('website.beneficiary') }}:
            {{ $beneficiary->full_name }}
        </h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.document_title') }}</th>
                        <th>{{ __('website.document_type') }}</th>
                        <th>{{ __('website.file_size') }}</th>
                        <th>{{ __('website.uploaded_by') }}</th>
                        <th>{{ __('website.upload_date') }}</th>
                        <th>{{ __('website.notes') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($documents as $document)

                        <tr>
                            <td>{{ $document->title }}</td>

                            <td>
                                {{ $documentTypes[$document->document_type] ?? __('website.other') }}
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
                                        {{ __('website.download') }}
                                    </a>
                                @endcan

                                @can('documents.update')
                                    <a href="{{ route('dashboard.beneficiaries.documents.edit', [$beneficiary, $document]) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        {{ __('website.edit') }}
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
                                                data-confirm="{{ __('website.are_you_sure_you_want_to_delete_this_document') }}"
                                                onclick="return confirm(this.dataset.confirm)">
                                            {{ __('website.delete') }}
                                        </button>

                                    </form>
                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('website.no_documents_registered') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $documents->links() }}

        <a href="{{ route('dashboard.beneficiaries.show', $beneficiary) }}"
           class="btn btn-secondary mt-3">
            {{ __('website.back_to_beneficiary_details') }}
        </a>

    </div>
</div>

@endsection
