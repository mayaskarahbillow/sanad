@extends('layouts.dashboard.index')

@section('title', __('تعديل طلب المساعدة'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('تعديل طلب المساعدة') }}
        </h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.aid-requests.update', $aidRequest) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.aid-requests._form')

        </form>

    </div>

</div>

@endsection