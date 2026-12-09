@extends('layouts.dashboard.index')

@section('title', __('توزيع الموظفين'))

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            {{ __('توزيع الموظفين على المشروع') }}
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

            <h5>{{ __('إضافة موظفين للمشروع') }}</h5>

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
                        {{ __('حفظ التوزيع') }}
                    </button>

                </form>

            @else
                <p class="text-muted">
                    {{ __('لا يوجد موظفون متاحون للتوزيع') }}
                </p>
            @endif

            <hr>

        @endcan

        <h5>{{ __('الموظفون الموزعون على المشروع') }}</h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>{{ __('اسم الموظف') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('تاريخ التوزيع') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($assignedAdmins as $admin)

                        <tr>
                            <td>{{ $admin->name }}</td>

                            <td>
                                {{ $admin->status === 'active'
                                    ? __('فعال')
                                    : __('غير فعال') }}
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
                                                data-confirm="{{ __('هل أنت متأكد من إلغاء التوزيع؟') }}"
                                                onclick="return confirm(this.dataset.confirm)">

                                            {{ __('إلغاء التوزيع') }}

                                        </button>

                                    </form>

                                @endcan

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                {{ __('لا يوجد موظفون موزعون على هذا المشروع') }}
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="{{ route('dashboard.projects.index') }}"
           class="btn btn-secondary">

            {{ __('العودة إلى المشاريع') }}

        </a>

    </div>
</div>

@endsection