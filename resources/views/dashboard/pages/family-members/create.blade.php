@extends('layouts.dashboard.index')

@section('title', __('إضافة فرد للأسرة'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('إضافة فرد للأسرة') }}
        </h3>
    </div>

    <div class="card-body">

        <h4>{{ $beneficiary->full_name }}</h4>

        <form method="POST"
              action="{{ route('dashboard.beneficiaries.family-members.store', $beneficiary) }}">

            @csrf

            @include('dashboard.pages.family-members._form', [
                'familyMember' => null
            ])

        </form>

    </div>
</div>

@endsection