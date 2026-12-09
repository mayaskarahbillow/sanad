<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('لوحة التحكم')) | SANAD</title>
    <script src="{{ asset('js/sanad-theme.js') }}"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('dashboard/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sanad.css') }}">
    @stack('styles')
</head>
@php
    $isAdmin = request()->is('admin/*');
    $account = auth($isAdmin ? 'admin' : 'web')->user();
    $dashboardRoute = $isAdmin ? 'dashboard.index' : 'user.dashboard';
    $securityRoute = $isAdmin ? 'dashboard.two-factor-auth' : 'user.two-factor-auth';
@endphp
<body class="hold-transition sidebar-mini sanad-dashboard">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand">
        <button class="nav-link btn btn-link" type="button" data-widget="pushmenu" aria-label="{{ __('القائمة') }}">☰</button>
        <span class="nav-link d-none d-sm-inline">{{ $isAdmin ? __('لوحة الإدارة') : __('لوحة المستخدم') }}</span>
        <div class="d-flex align-items-center" style="margin-inline-start: auto; gap: 10px;">
            <x-sanad-language />
            <button type="button" class="sanad-theme-button" data-theme-toggle data-light-label="{{ __('☀ الوضع النهاري') }}" data-dark-label="{{ __('☾ الوضع الليلي') }}">{{ __('الوضع الليلي') }}</button>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('تسجيل الخروج') }}</button>
            </form>
        </div>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-2">
       <a href="{{ route($dashboardRoute) }}"
   class="brand-link sanad-sidebar-brand">

    <img src="{{ asset('images/logo-sanad.png') }}"
         alt="SANAD"
         class="sanad-sidebar-logo">

    <span class="brand-text">
        <strong>سَنَد</strong>
        <strong class="sanad-brand-en">SANAD</strong>
    </span>

</a>
        <div class="sidebar">
            <div class="p-3" style="color:#e5eee4;">
                <strong>{{ $account->name }}</strong>
                <div class="small">{{ $isAdmin ? __('حساب إداري') : __('حساب مستخدم') }}</div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="{{ route($dashboardRoute) }}" class="nav-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">⌂</span><p>{{ __('الرئيسية') }}</p>
                        </a>
                    </li>
                    @if($isAdmin)
                        @can('admins.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.admins.index') }}" class="nav-link {{ request()->routeIs('dashboard.admins.*') ? 'active' : '' }}">
                                    <span class="nav-icon" aria-hidden="true">♟</span><p>{{ __('الموظفون') }}</p>
                                </a>
                            </li>
                        @endcan
                      @can('project_categories.view')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.project-categories.index') }}"
                            class="nav-link {{ request()->routeIs('dashboard.project-categories.*') ? 'active' : '' }}">
                                <span class="nav-icon" aria-hidden="true">▦</span>
                                <p>{{ __('تصنيفات المشاريع') }}</p>
                            </a>
                        </li>
                    @endcan

                          @can('projects.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.projects.index') }}"
                                class="nav-link {{ request()->routeIs('dashboard.projects.*') ? 'active' : '' }}">
                                    <span class="nav-icon" aria-hidden="true">▦</span>
                                    <p>{{ __('المشاريع الإنسانية') }}</p>
                                </a>
                            </li>
                        @endcan
                                                @can('beneficiaries.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.beneficiaries.index') }}"
                                class="nav-link {{ request()->routeIs('dashboard.beneficiaries.*') ? 'active' : '' }}">
                                    <span class="nav-icon" aria-hidden="true">♟</span>
                                    <p>{{ __('إدارة المستفيدين') }}</p>
                                </a>
                            </li>
                        @endcan
                        @can('aid_requests.view')
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.aid-requests.index') }}"
                                    class="nav-link {{ request()->routeIs('dashboard.aid-requests.*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">▤</span>
                                        <p>{{ __('طلبات المساعدات') }}</p>
                                    </a>
                                </li>
                                                @endcan
                                                @can('donors.view')
                        <li class="nav-item">
                            <a href="{{ route('dashboard.donors.index') }}"
                            class="nav-link {{ request()->routeIs('dashboard.donors.*') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-hand-holding-heart"></i>

                                <p>{{ __('إدارة المتبرعين') }}</p>

                            </a>
                        </li>
                    @endcan
                        @can('roles.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.roles.index') }}" class="nav-link {{ request()->routeIs('dashboard.roles.index', 'dashboard.roles.create', 'dashboard.roles.edit') ? 'active' : '' }}">
                                    <span class="nav-icon" aria-hidden="true">♙</span><p>{{ __('الأدوار والصلاحيات') }}</p>
                                </a>
                            </li>
                        @endcan
                                                    @can('donations.view')
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.donations.index') }}"
                                    class="nav-link {{ request()->routeIs('dashboard.donations.*') ? 'active' : '' }}">

                                        <i class="nav-icon fas fa-gift"></i>

                                        <p>{{ __('إدارة التبرعات') }}</p>

                                    </a>
                                </li>
                                                    @endcan
                                                    @can('warehouses.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.warehouses.index') }}"
                                class="nav-link {{ request()->routeIs('dashboard.warehouses.*') ? 'active' : '' }}">

                                    <i class="nav-icon fas fa-warehouse"></i>

                                    <p>{{ __('إدارة المستودعات') }}</p>

                                </a>
                            </li>
                        @endcan
                        @if($account->super_admin)
                            @can('roles.assign')
                                <li class="nav-item">
                                    <a href="{{ route('dashboard.roles.users.index') }}" class="nav-link {{ request()->routeIs('dashboard.roles.users.*') ? 'active' : '' }}">
                                        <span class="nav-icon" aria-hidden="true">☷</span><p>{{ __('توزيع الأدوار') }}</p>
                                    </a>
                                </li>
                            @endcan
                        @endif
                        @can('logs.view')
                            <li class="nav-item">
                                <a href="{{ route('dashboard.logs.index') }}" class="nav-link {{ request()->routeIs('dashboard.logs.*') ? 'active' : '' }}">
                                    <span class="nav-icon" aria-hidden="true">☷</span><p>{{ __('activity.title') }}</p>
                                </a>
                            </li>
                        @endcan
                    @endif
                    <li class="nav-item">
                        <a href="{{ route($securityRoute) }}" class="nav-link {{ request()->routeIs($securityRoute) ? 'active' : '' }}">
                            <span class="nav-icon" aria-hidden="true">⚿</span><p>{{ __('أمان الحساب') }}</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <main class="content-wrapper">
        <section class="content pt-4 pb-4">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </main>
    <footer class="main-footer text-sm">SANAD &middot; {{ __('منصة إدارة المساعدات الإنسانية') }}</footer>
</div>
<script src="{{ asset('dashboard/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('dashboard/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dashboard/dist/js/adminlte.min.js') }}"></script>
@stack('scripts')
</body>
</html>
