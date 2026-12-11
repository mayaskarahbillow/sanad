
@extends('layouts.dashboard.index')

@section('title', __('website.assign_roles'))

@section('content')

    <div class="sanad-role-assignment">

        <h1 class="sanad-assignment-title">
            {{ __('website.assign_roles') }}
        </h1>

        <p class="text-muted mb-3">
            {{ __('website.choose_roles_for_each_employee_super_administrator_accounts_are_exclud') }}
        </p>

        @include('dashboard.pages.roles._messages')

        {{-- Search --}}
        <form method="GET"
              action="{{ route('dashboard.roles.users.index') }}"
              class="sanad-assignment-search">

            <input class="form-control"
                   name="q"
                   value="{{ $q }}"
                   placeholder="{{ __('website.search_by_name_or_email') }}"
                   aria-label="{{ __('website.search_by_name_or_email') }}">

            <button class="btn btn-primary" type="submit">
                {{ __('website.search_2') }}
            </button>

        </form>

        {{-- No roles notice --}}
        @if($roles->isEmpty())
            <div class="sanad-page-note">
                <span class="sanad-page-note-icon">ℹ</span>

                <span>
                    {{ __('website.create_a_role_before_assigning_it_to_employees') }}
                </span>
            </div>
        @endif

        {{-- Employees --}}
        @forelse($users as $user)

            <div class="card sanad-assignment-card">
                <div class="card-body">

                    <div class="sanad-employee-header">

                        <div class="sanad-employee-info">

                            <div class="sanad-employee-avatar">
                                {{ mb_substr($user->name, 0, 1) }}
                            </div>

                            <div>
                                <h2 class="sanad-employee-name">
                                    {{ $user->name }}
                                </h2>

                                <p class="sanad-employee-email">
                                    <bdi>{{ $user->email }}</bdi>
                                </p>
                            </div>

                        </div>

                        <span class="sanad-employee-status {{ $user->status === 'active' ? 'is-active' : 'is-inactive' }}">
                            {{ $user->status === 'active' ? __('website.active') : __('website.inactive') }}
                        </span>

                    </div>

                    <form method="POST"
                          action="{{ route('dashboard.roles.users.update', $user) }}"
                          class="sanad-assignment-form">

                        @csrf
                        @method('PUT')

                        @if($roles->isNotEmpty())

                            <h3 class="sanad-assignment-label">
                                {{ app()->getLocale() === 'ar' ? 'الأدوار المتاحة' : 'Available roles' }}
                            </h3>

                            <div class="sanad-role-options">

                                @foreach($roles as $role)

                                    <label class="sanad-role-option">

                                        <input type="checkbox"
                                               name="roles[]"
                                               value="{{ $role->id }}"
                                               @checked($user->roles->contains('id', $role->id))>

                                        <span>{{ $role->name }}</span>

                                    </label>

                                @endforeach

                            </div>

                        @endif

                        <div class="sanad-assignment-actions">

                            <button class="btn btn-primary"
                                    type="submit">
                                {{ __('website.save_roles') }}
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        @empty

            <div class="card">
                <div class="card-body text-muted text-center">
                    {{ __('website.no_matching_employees') }}
                </div>
            </div>

        @endforelse

        {{ $users->links('pagination::bootstrap-4') }}

    </div>

@endsection
