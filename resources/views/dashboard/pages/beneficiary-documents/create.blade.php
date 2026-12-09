@extends('layouts.dashboard.index')

@section('title', __('رفع وثيقة'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('رفع وثيقة جديدة') }}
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
                <label>{{ __('عنوان الوثيقة') }}</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       maxlength="255"
                       value="{{ old('title') }}"
                       required>
            </div>

            <div class="form-group mb-3">

                <label>{{ __('نوع الوثيقة') }}</label>

                <select name="document_type"
                        class="form-control" required>

                    <option value="">
                        {{ __('اختر نوع الوثيقة') }}
                    </option>

                    @foreach([
                        'identity' => __('وثيقة هوية'),
                        'family_record' => __('دفتر عائلة'),
                        'medical' => __('وثيقة طبية'),
                        'proof_of_residence' => __('إثبات إقامة'),
                        'other' => __('أخرى'),
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('document_type') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group mb-3">

                <label>{{ __('اختر الملف') }}</label>

                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".pdf,.jpg,.jpeg,.png"
                       required>

                <small class="text-muted">
                    {{ __('الملفات المسموحة: PDF وJPG وPNG، بحجم أقصى 5 ميغابايت.') }}
                </small>

            </div>

            <div class="form-group mb-3">

                <label>{{ __('الملاحظات') }}</label>

                <textarea name="notes"
                          class="form-control"
                          rows="4"
                          maxlength="5000">{{ old('notes') }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">
                {{ __('رفع الوثيقة') }}
            </button>

            <a href="{{ route('dashboard.beneficiaries.documents.index', $beneficiary) }}"
               class="btn btn-secondary">
                {{ __('إلغاء') }}
            </a>

        </form>

    </div>
</div>

@endsection