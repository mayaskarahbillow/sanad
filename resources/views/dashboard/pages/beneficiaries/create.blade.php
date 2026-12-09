@extends('layouts.dashboard.index')

@section('title', __('إضافة مستفيد'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('إضافة مستفيد') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.beneficiaries.store') }}">

            @csrf

            @include('dashboard.pages.beneficiaries._form', [
                'beneficiary' => null
            ])

        </form>

    </div>
</div>

@endsection