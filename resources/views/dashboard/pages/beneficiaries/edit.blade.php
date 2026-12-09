@extends('layouts.dashboard.index')

@section('title', __('تعديل مستفيد'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('تعديل مستفيد') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.beneficiaries.update', $beneficiary) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.beneficiaries._form')

        </form>

    </div>
</div>

@endsection