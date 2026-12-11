<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('website.dashboard')) | SANAD</title>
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
        <button class="nav-link btn btn-link" type="button" data-widget="pushmenu" aria-label="{{ __('website.menu') }}">☰</button>
        <span class="nav-link d-none d-sm-inline">{{ $isAdmin ? __('website.administration') : __('website.user_dashboard') }}</span>
        <div class="d-flex align-items-center" style="margin-inline-start: auto; gap: 10px;">
            <x-sanad-language />
            <button type="button" class="sanad-theme-button" data-theme-toggle data-light-label="{{ __('website.light_mode') }}" data-dark-label="{{ __('website.dark_mode') }}">{{ __('website.dark_mode_2') }}</button>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('website.log_out') }}</button>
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
                <div class="small">{{ $isAdmin ? __('website.staff_account') : __('website.user_account') }}</div>
            </div>
            <nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

        <li class="sanad-nav-heading">
            {{ __('website.sidebar_general') }}
        </li>

        <li class="nav-item">
            <a href="{{ route($dashboardRoute) }}"
               class="nav-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">⌂</span>
                <p>{{ __('website.home') }}</p>
            </a>
        </li>

        @if($isAdmin)

            @php
                $groups = [
                    [
                        'title' => 'website.sidebar_projects',
                        'links' => [
                            [
                                'project_categories.view',
                                'dashboard.project-categories.index',
                                ['dashboard.project-categories.*'],
                                '▦',
                                'website.project_categories',
                            ],
                            [
                                'projects.view',
                                'dashboard.projects.index',
                                ['dashboard.projects.*'],
                                '▦',
                                'website.humanitarian_projects',
                            ],
                            [
                                'beneficiaries.view',
                                'dashboard.beneficiaries.index',
                                ['dashboard.beneficiaries.*'],
                                '♟',
                                'website.manage_beneficiaries',
                            ],
                            [
                                'aid_requests.view',
                                'dashboard.aid-requests.index',
                                ['dashboard.aid-requests.*'],
                                '▤',
                                'website.aid_requests',
                            ],
                        ],
                    ],
                    [
                        'title' => 'website.sidebar_donations',
                        'links' => [
                            [
                                'donors.view',
                                'dashboard.donors.index',
                                ['dashboard.donors.*'],
                                '♙',
                                'website.donor_management',
                            ],
                            [
                                'donations.view',
                                'dashboard.donations.index',
                                ['dashboard.donations.*'],
                                '◇',
                                'website.donation_management',
                            ],
                        ],
                    ],
                    [
                        'title' => 'website.sidebar_inventory',
                        'links' => [
                            [
                                'warehouses.view',
                                'dashboard.warehouses.index',
                                ['dashboard.warehouses.*'],
                                '▣',
                                'website.warehouse_management',
                            ],
                            [
                                'inventory.view',
                                'dashboard.inventory-items.index',
                                ['dashboard.inventory-items.*'],
                                '▦',
                                'website.inventory_items',
                            ],
                            [
                                'inventory.view',
                                'dashboard.warehouse-stocks.index',
                                ['dashboard.warehouse-stocks.*'],
                                '▤',
                                'website.warehouse_stock_balances',
                            ],
                            [
                                'inventory.view',
                                'dashboard.stock-movements.index',
                                ['dashboard.stock-movements.*'],
                                '⇄',
                                'website.stock_movement_history',
                            ],
                            [
                                'distributions.view',
                                'dashboard.distributions.index',
                                ['dashboard.distributions.*'],
                                '♡',
                                'website.aid_distribution',

                            ],
                        ],
                    ],
                    [
                        'title' => 'website.sidebar_reports',
                        'links' => [
                            [
                                'reports.view',
                                'dashboard.reports.index',
                                ['dashboard.reports.*'],
                                '▥',
                                'website.reports',

                            ],
                            [
                                'logs.view',
                                'dashboard.logs.index',
                                ['dashboard.logs.*'],
                                '☷',
                                'activity.title',
                            ],
                        ],
                    ],
                    [
                        'title' => 'website.sidebar_administration',
                        'links' => [
                            [
                                'admins.view',
                                'dashboard.admins.index',
                                ['dashboard.admins.*'],
                                '♟',
                                'website.staff',
                            ],
                            [
                                'roles.view',
                                'dashboard.roles.index',
                                [
                                    'dashboard.roles.index',
                                    'dashboard.roles.create',
                                    'dashboard.roles.edit',
                                ],
                                '♙',
                                'website.roles_and_permissions',
                            ],
                            [
                                'roles.assign',
                                'dashboard.roles.users.index',
                                ['dashboard.roles.users.*'],
                                '☷',
                                'website.assign_roles',

                            ],
                        ],
                    ],
                ];

            @endphp

            @foreach($groups as $group)

                @php
                    $visibleLinks = [];
                @endphp

                @foreach($group['links'] as $link)
                    @if(!($link[5] ?? false) || $account->super_admin)
                        @canAbility($link[0])
                            @php
                                $visibleLinks[] = $link;
                            @endphp
                        @endcanAbility
                    @endif
                @endforeach

                @if(count($visibleLinks) > 0)

                    <li class="sanad-nav-heading">
                        {{ __($group['title']) }}
                    </li>

                    @foreach($visibleLinks as $link)

                        <li class="nav-item">
                            <a href="{{ route($link[1]) }}"
                               class="nav-link {{ request()->routeIs(...$link[2]) ? 'active' : '' }}">

                                <span class="nav-icon" aria-hidden="true">
                                    {{ $link[3] }}
                                </span>

                                <p>{{ __($link[4]) }}</p>

                            </a>
                        </li>

                    @endforeach

                @endif

            @endforeach

        @endif
@if(!$isAdmin)

    <li class="sanad-nav-heading">
        {{ __('portal.services') }}
    </li>

    <li class="nav-item">
        <a href="{{ route('user.projects') }}"
           class="nav-link {{ request()->routeIs('user.projects') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            <p>{{ __('portal.projects') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('user.aid-requests.create') }}"
           class="nav-link {{ request()->routeIs('user.aid-requests.create') ? 'active' : '' }}">
            <span class="nav-icon">＋</span>
            <p>{{ __('portal.apply') }}</p>
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('user.aid-requests.index') }}"
           class="nav-link {{ request()->routeIs('user.aid-requests.index') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            <p>{{ __('portal.requests') }}</p>
        </a>
    </li>

@endif
        <li class="sanad-nav-heading">
            {{ __('website.sidebar_account') }}
        </li>

        <li class="nav-item">
            <a href="{{ route($securityRoute) }}"
               class="nav-link {{ request()->routeIs($securityRoute) ? 'active' : '' }}">
                <span class="nav-icon" aria-hidden="true">⚿</span>
                <p>{{ __('website.account_security') }}</p>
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
    <footer class="main-footer text-sm">SANAD &middot; {{ __('website.humanitarian_aid_management_platform') }}</footer>
</div>
<script src="{{ asset('dashboard/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('dashboard/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('dashboard/dist/js/adminlte.min.js') }}"></script>
<script src="{{ asset('js/password-toggle.js') }}" defer></script>
@stack('scripts')
</body>
</html>
