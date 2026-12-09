@extends('layouts.dashboard.index')

@section('title', __('إضافة متبرع'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('إضافة متبرع') }}
        </h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.donors.store') }}">

            @csrf

            @include('dashboard.pages.donors._form', [
                'donor' => null
            ])

            <button type="submit" class="btn btn-primary">
                {{ __('حفظ') }}
            </button>

            <a href="{{ route('dashboard.donors.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection