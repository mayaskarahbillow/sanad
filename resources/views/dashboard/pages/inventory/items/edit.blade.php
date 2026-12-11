@extends('layouts.dashboard.index')

@section('title', __('website.edit_item'))

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">{{ __('website.edit_item') }}</h3>
    </div>

    <div class="card-body">

        <form method="POST"
              action="{{ route('dashboard.inventory-items.update', $inventoryItem) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.inventory.items._form')

            <button type="submit" class="btn btn-primary">
                {{ __('website.save_changes') }}
            </button>

            <a href="{{ route('dashboard.inventory-items.index') }}"
               class="btn btn-secondary">
                {{ __('رجوع') }}
            </a>

        </form>

    </div>

</div>

@endsection