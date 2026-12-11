@extends('layouts.dashboard.index')

@section('title', __('website.upload_document'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.upload_new_document') }}
        </h3>
    </div>

    <div class="card-body">

        <h4>{{ $beneficiary->full_name }}</h4>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              enctype="multipart/form-data"
              action="{{ route('dashboard.beneficiaries.documents.store', $beneficiary) }}">

            @csrf

            <div class="form-group mb-3">
                <label>{{ __('website.document_title') }}</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       maxlength="255"
                       value="{{ old('title') }}"
                       required>
            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.document_type') }}</label>

                <select name="document_type"
                        class="form-control" required>

                    <option value="">
                        {{ __('website.select_document_type') }}
                    </option>

                    @foreach([
                        'identity' => __('وثيقة هوية'),
                        'family_record' => __('website.family_register'),
                        'medical' => __('وثيقة طبية'),
                        'proof_of_residence' => __('website.proof_of_residence'),
                        'other' => __('website.other'),
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('document_type') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.select_a_file') }}</label>

                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required>

                <small class="text-muted">
                    {{ __('website.allowed_files_pdf_jpg_and_png_up_to_5_mb') }}
                </small>

            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.notes') }}</label>

                <textarea name="notes"
                          class="form-control"
                          rows="4"
                          maxlength="5000">{{ old('notes') }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">
                {{ __('website.upload_document_2') }}
            </button>

            <a href="{{ route('dashboard.beneficiaries.documents.index', $beneficiary) }}"
               class="btn btn-secondary">
                {{ __('website.cancel') }}
            </a>

        </form>

    </div>
</div>

@endsection