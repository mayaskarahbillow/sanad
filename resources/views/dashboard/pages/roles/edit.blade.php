@extends('layouts.dashboard.index')
@section('title', __('تعديل الدور'))
@section('content')
    <h1 class="h3 font-weight-bold mb-4">{{ __('تعديل الدور') }}</h1>
    @include('dashboard.pages.roles._messages')
    <form method="POST" action="{{ route('dashboard.roles.update', $role) }}">
        @csrf
        @method('PUT')
        @include('dashboard.pages.roles._form')
    </form>
@endsection
