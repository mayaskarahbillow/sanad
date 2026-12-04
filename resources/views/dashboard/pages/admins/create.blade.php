@extends('layouts.dashboard.index')
@section('title', __('إضافة موظف'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('إضافة موظف') }}</h1>
    @include('dashboard.pages.roles._messages')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('dashboard.admins.store') }}">
            @include('dashboard.pages.admins._form')
        </form>
    </div></div>
@endsection
