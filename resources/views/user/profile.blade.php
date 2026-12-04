@extends('layouts.dashboard.index')

@section('title', __('sanad_profile.title'))

@section('content')
<h1 class="h3 mb-4">{{ __('sanad_profile.title') }}</h1>
@if (session('status'))
    <div class="alert alert-success">{{ __('sanad_profile.saved') }}</div>
@endif
@php($user = auth('web')->user())
<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card"><div class="card-body">
            <h2 class="h5">{{ __('sanad_profile.details') }}</h2>
            <form method="POST" action="{{ route('user-profile-information.update') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">{{ __('الاسم') }}</label>
                    <input id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name">
                    @error('name', 'updateProfileInformation')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">{{ __('البريد الإلكتروني') }}</label>
                    <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="email" dir="ltr">
                    @error('email', 'updateProfileInformation')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary">{{ __('حفظ') }}</button>
            </form>
           
        </div></div>
    </div>
    <div class="col-lg-6 mb-3">
        <div class="card"><div class="card-body">
            <h2 class="h5">{{ __('sanad_profile.change_password') }}</h2>
            <form method="POST" action="{{ route('user-password.update') }}">
                @csrf
                @method('PUT')
                @foreach (['current_password', 'password', 'password_confirmation'] as $field)
                    <div class="form-group">
                        <label for="{{ $field }}">{{ __('sanad_profile.'.$field) }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="password" class="form-control" required autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}">
                        @error($field, 'updatePassword')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <button class="btn btn-primary">{{ __('حفظ') }}</button>
            </form>
        </div></div>
    </div>
</div>
<a class="btn btn-outline-primary" href="{{ route('user.dashboard') }}">{{ __('الرئيسية') }}</a>
@endsection
