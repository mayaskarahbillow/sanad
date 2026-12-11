@extends('layouts.dashboard.index')
@section('title', __('website.staff'))
@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px;">
        <div><h1 class="h3 font-weight-bold mb-1">{{ __('website.staff') }}</h1><p class="text-muted mb-0">{{ __('website.manage_staff_accounts_in_sanad') }}</p></div>
        @if(auth('admin')->user()->super_admin)
            @can('admins.create')
                <a class="btn btn-primary" href="{{ route('dashboard.admins.create') }}">+ {{ __('website.add_employee') }}</a>
            @endcan
        @endif
    </div>
    @include('dashboard.pages.roles._messages')
    <div class="card"><div class="card-body">
        <form method="GET" action="{{ route('dashboard.admins.index') }}" class="row align-items-end mb-3">
            <div class="col-md-5 mb-2"><label for="q">{{ __('website.search') }}</label><input id="q" name="q" class="form-control" value="{{ $q }}" placeholder="{{ __('website.name_or_email') }}"></div>
            <div class="col-md-3 mb-2"><label for="status">{{ __('website.status') }}</label><select id="status" name="status" class="form-control"><option value="">{{ __('website.all') }}</option><option value="active" @selected($status === 'active')>{{ __('website.active') }}</option><option value="inactive" @selected($status === 'inactive')>{{ __('website.inactive') }}</option></select></div>
            <div class="col-md-4 mb-2"><button class="btn btn-primary">{{ __('website.search_2') }}</button> <a class="btn btn-outline-primary" href="{{ route('dashboard.admins.index') }}">{{ __('website.clear_filter') }}</a></div>
        </form>
        <div class="table-responsive"><table class="table table-hover" style="text-align:start;">
            <thead><tr><th>{{ __('website.name') }}</th><th>{{ __('website.email') }}</th><th>{{ __('website.roles') }}</th><th>{{ __('website.status') }}</th><th>{{ __('website.two_factor_authentication') }}</th><th>{{ __('website.actions') }}</th></tr></thead>
            <tbody>
            @forelse($admins as $admin)
                <tr>
                    <td>{{ $admin->name }}</td><td dir="ltr">{{ $admin->email }}</td>
                    <td>@if($admin->super_admin)<span class="sanad-status">{{ __('website.super_administrator') }}</span>@else{{ $admin->roles->pluck('name')->implode('، ') ?: __('website.no_role') }}@endif</td>
                    <td><span class="badge {{ $admin->status === 'active' ? 'badge-success' : 'badge-secondary' }}">{{ $admin->status === 'active' ? __('website.active') : __('website.inactive') }}</span></td>
                    <td>{{ $admin->two_factor_secret && $admin->two_factor_confirmed_at ? __('website.enabled') : __('website.disabled') }}</td>
                    <td>
                        @if(auth('admin')->user()->super_admin && !$admin->super_admin)
                            <div class="d-flex flex-wrap" style="gap:6px;">
                                @can('admins.update')<a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.admins.edit', $admin) }}">{{ __('website.edit') }}</a>@endcan
                                @can('admins.status')
                                    <form method="POST" action="{{ route('dashboard.admins.status', $admin) }}" onsubmit="return confirm(this.dataset.message)" data-message="{{ __('website.change_this_account_s_status') }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $admin->status === 'active' ? 'inactive' : 'active' }}">
                                        <button class="btn btn-sm {{ $admin->status === 'active' ? 'btn-outline-danger' : 'btn-outline-primary' }}" type="submit">{{ $admin->status === 'active' ? __('website.deactivate') : __('website.activate') }}</button>
                                    </form>
                                @endcan
                                @can('roles.assign')<a class="btn btn-sm btn-outline-primary" href="{{ route('dashboard.roles.users.index', ['q' => $admin->email]) }}">{{ __('website.assign_roles') }}</a>@endcan
                            </div>
                        @else — @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('website.no_results') }}</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $admins->links('pagination::bootstrap-4') }}
    </div></div>
@endsection
