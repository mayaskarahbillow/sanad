@extends('layouts.dashboard.index')

@section('title', __('تعديل مشروع'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('تعديل مشروع') }}</h3>
    </div>

    <div class="card-body">
        <form method="POST"
              action="{{ route('dashboard.projects.update', $project) }}">

            @csrf
            @method('PUT')

            @include('dashboard.pages.projects._form')

        </form>
    </div>
</div>

@endsection