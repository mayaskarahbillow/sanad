@extends('layouts.dashboard.index')

@section('title', __('website.assign_employees'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('website.assign_employees_to_the_project') }}
        </h3>
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h4>
            {{ app()->getLocale() === 'ar'
                ? $project->name_ar
                : $project->name_en }}
        </h4>

        <hr>

        @can('projects.assignments.create')

            <h5>{{ __('website.assign_employees_to_the_project_2') }}</h5>

            @if($availableAdmins->isNotEmpty())

                <form method="POST"
                      action="{{ route('dashboard.projects.assignments.store', $project) }}">

                    @csrf

                    <div class="form-group mb-3">

                        @foreach($availableAdmins as $admin)
                            <div class="form-check mb-2">

                                <input type="checkbox"
                                       name="admin_ids[]"
                                       value="{{ $admin->id }}"
                                       id="admin-{{ $admin->id }}"
                                       class="form-check-input"
                                       @checked(in_array($admin->id, old('admin_ids', [])))>

                                <label class="form-check-label"
                                       for="admin-{{ $admin->id }}">
                                    {{ $admin->name }}
                                </label>

                            </div>
                        @endforeach

                    </div>

                    <button type="submit"
                            class="btn btn-primary">
                        {{ __('website.save_assignments') }}
                    </button>

                </form>

            @else
                <p class="text-muted">
                    {{ __('website.no_employees_available_for_assignment') }}
                </p>
            @endif

            <hr>

        @endcan

        <h5>{{ __('website.employees_assigned_to_the_project') }}</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('website.employee_name') }}</th>
                        <th>{{ __('website.status') }}</th>
                        <th>{{ __('website.assignment_date') }}</th>
                        <th>{{ __('website.actions') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($assignedAdmins as $admin)

                        <tr>
                            <td>{{ $admin->name }}</td>

                            <td>
                                {{ $admin->status === 'active'
                                    ? __('website.active_2')
                                    : __('website.inactive_2') }}
                            </td>

                            <td>
                                {{ $admin->pivot->created_at?->format('Y-m-d') }}
                            </td>

                            <td>

                                @can('projects.assignments.delete')

                                    <form method="POST"
                                          action="{{ route('dashboard.projects.assignments.destroy', [$project, $admin]) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                data-confirm="{{ __('website.are_you_sure_you_want_to_unassign_this_employee') }}"
                                                onclick="return confirm(this.dataset.confirm)">

                                            {{ __('website.unassign') }}

                                        </button>

                                    </form>

                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                {{ __('website.no_employees_assigned_to_this_project') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="{{ route('dashboard.projects.index') }}"
           class="btn btn-secondary">

            {{ __('website.back_to_projects') }}

        </a>

    </div>
</div>

@endsection