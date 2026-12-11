@extends('layouts.dashboard.index')

@section('title', __('website.edit_document_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.edit_document_details') }}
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
              action="{{ route('dashboard.beneficiaries.documents.update', [$beneficiary, $document]) }}">

            @csrf
            @method('PUT')

            <div class="form-group mb-3">

                <label>{{ __('website.document_title') }}</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       maxlength="255"
                       value="{{ old('title', $document->title) }}"
                       required>

            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.document_type') }}</label>

                <select name="document_type"
                        class="form-control" required>

                    @foreach([
                        'identity' => __('وثيقة هوية'),
                        'family_record' => __('website.family_register'),
                        'medical' => __('وثيقة طبية'),
                        'proof_of_residence' => __('website.proof_of_residence'),
                        'other' => __('website.other'),
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('document_type', $document->document_type) === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.current_file_name') }}</label>

                <p class="form-control">
                    {{ $document->original_name }}
                </p>

            </div>

            <div class="form-group mb-3">

                <label>{{ __('website.notes') }}</label>

                <textarea name="notes"
                          class="form-control"
                          rows="4"
                          maxlength="5000">{{ old('notes', $document->notes) }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">
                {{ __('website.save_changes') }}
            </button>

            <a href="{{ route('dashboard.beneficiaries.documents.index', $beneficiary) }}"
               class="btn btn-secondary">
                {{ __('website.cancel') }}
            </a>

        </form>

    </div>
</div>

@endsection