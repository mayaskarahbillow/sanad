@extends('layouts.dashboard.index')

@section('title', __('لوحة الإدارة'))

@section('content')
    <div class="sanad-hero mb-4">
        <p class="mb-2">SANAD | {{ __('منصة إدارة المساعدات الإنسانية') }}</p>
        <h1 class="mb-2">{{ __('مرحبًا') }}، {{ auth('admin')->user()->name }}</h1>
        <p class="mb-0">{{ __('لوحة إدارة ومتابعة العمل الإنساني') }}</p>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 font-weight-bold">{{ __('حسابي') }}</h2>
                    <p class="text-muted" dir="ltr" style="text-align:start;">{{ auth('admin')->user()->email }}</p>
                    <span class="sanad-status">{{ auth('admin')->user()->super_admin ? __('مدير النظام الرئيسي') : __('حساب إداري') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 font-weight-bold">{{ __('أمان الحساب') }}</h2>
                    <p class="text-muted">{{ __('إدارة المصادقة الثنائية ورموز الاسترداد') }}</p>
                    <a class="btn btn-primary" href="{{ route('dashboard.two-factor-auth') }}">{{ __('إعدادات الأمان') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
