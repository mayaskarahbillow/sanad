@extends('layouts.dashboard.index')
@section('title', __('إضافة دور'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('إضافة دور') }}</h1>
    @include('dashboard.pages.roles._messages')
    <form method="POST" action="{{ route('dashboard.roles.store') }}">
        @csrf
        
        @include('dashboard.pages.roles._form')
    </form>
@endsection
