@extends('layouts.dashboard.index')
@section('title', __('website.edit_role'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('website.edit_role') }}</h1>
    @include('dashboard.pages.roles._messages')
    <form method="POST" action="{{ route('dashboard.roles.update', $role) }}">
        @csrf
        @method('PUT')
        @include('dashboard.pages.roles._form')
    </form>
@endsection
