@extends('layouts.dashboard.index')

@section('title', __('website.add_donation'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.add_donation') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.donations.store') }}">

            @csrf

            @include('dashboard.pages.donations._form', [
                'donation' => null
            ])

            <button type="submit" class="btn btn-primary">
                {{ __('website.save') }}
            </button>

            <a href="{{ route('dashboard.donations.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection