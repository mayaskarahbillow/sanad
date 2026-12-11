@extends('layouts.dashboard.index')

@section('title', __('website.edit_family_member_details'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.edit_family_member_details') }}
        </h3>
    </div>

    <div class="card-body">

        <h4>{{ $beneficiary->full_name }}</h4>

        <form method="POST"
              action="{{ route('dashboard.beneficiaries.family-members.update', [$beneficiary, $familyMember]) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.family-members._form')

        </form>

    </div>
</div>

@endsection