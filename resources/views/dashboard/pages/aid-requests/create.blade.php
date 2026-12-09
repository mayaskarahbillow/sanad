@extends('layouts.dashboard.index')

@section('title', __('إضافة طلب مساعدة'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('إضافة طلب مساعدة') }}
        </h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.aid-requests.store') }}">

            @csrf

            @include('dashboard.pages.aid-requests._form', [
                'aidRequest' => null
            ])

        </form>

    </div>

</div>

@endsection