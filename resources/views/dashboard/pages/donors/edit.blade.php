@extends('layouts.dashboard.index')

@section('title', __('تعديل متبرع'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('تعديل متبرع') }}
        </h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.donors.update', $donor) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.donors._form', [
                'donor' => $donor
            ])

            <button type="submit" class="btn btn-primary">
                {{ __('حفظ التعديلات') }}
            </button>

            <a href="{{ route('dashboard.donors.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection