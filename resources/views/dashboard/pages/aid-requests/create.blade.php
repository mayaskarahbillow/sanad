@extends('layouts.dashboard.index')

@section('title', __('website.add_aid_request'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.add_aid_request') }}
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