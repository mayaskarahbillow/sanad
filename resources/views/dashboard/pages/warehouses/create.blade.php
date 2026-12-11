@extends('layouts.dashboard.index')

@section('title', __('website.add_warehouse'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.add_warehouse') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.warehouses.store') }}">

            @csrf

            @include('dashboard.pages.warehouses._form', [
                'warehouse' => null
            ])

            <button type="submit" class="btn btn-primary">
                {{ __('website.save') }}
            </button>

            <a href="{{ route('dashboard.warehouses.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection