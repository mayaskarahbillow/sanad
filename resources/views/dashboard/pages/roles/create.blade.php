@extends('layouts.dashboard.index')
@section('title', __('website.add_role'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('website.add_role') }}</h1>
    @include('dashboard.pages.roles._messages')
    <form method="POST" action="{{ route('dashboard.roles.store') }}">
        @csrf
        
        @include('dashboard.pages.roles._form')
    </form>
@endsection
