@extends('layouts.dashboard.index')

@section('title', __('إضافة مشروع'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('إضافة مشروع') }}</h3>
    </div>

    <div class="card-body">
        <form method="POST"
              action="{{ route('dashboard.projects.store') }}">

            @csrf

            @include('dashboard.pages.projects._form', [
                'project' => null
            ])

        </form>
    </div>
</div>

@endsection
