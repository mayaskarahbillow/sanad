@extends('layouts.dashboard.index')
@section('title', __('website.edit_employee'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('website.edit_employee') }}</h1>
    @include('dashboard.pages.roles._messages')
    <div class="card"><div class="card-body">
        <form method="POST" action="{{ route('dashboard.admins.update', $admin) }}">
            @include('dashboard.pages.admins._form')
        </form>
    </div></div>
@endsection
