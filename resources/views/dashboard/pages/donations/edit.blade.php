@extends('layouts.dashboard.index')

@section('title', __('تعديل تبرع'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('تعديل تبرع') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.donations.update', $donation) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.donations._form')

            <button type="submit" class="btn btn-primary">
                {{ __('حفظ التعديلات') }}
            </button>

            <a href="{{ route('dashboard.donations.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection