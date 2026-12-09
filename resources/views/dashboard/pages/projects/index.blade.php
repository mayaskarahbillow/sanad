@extends('layouts.dashboard.index')

@section('title', __('المشاريع الإنسانية'))

@section('content')

@php
    $statusLabels = [
        'pending' => __('قيد الانتظار'),
        'active' => __('قيد التنفيذ'),
        'completed' => __('مكتمل'),
        'cancelled' => __('ملغى'),
    ];
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('المشاريع الإنسانية') }}</h3>

        @can('projects.create')
            <a href="{{ route('dashboard.projects.create') }}"
               class="btn btn-primary">
                {{ __('إضافة مشروع') }}
            </a>
        @endcan
    </div>

    <div class="card-body">

        @include('dashboard.pages.roles._messages')

        <form method="GET"
              action="{{ route('dashboard.projects.index') }}"
              class="row mb-3">

            <div class="col-md-4 mb-2">
                <input type="text" name="q"
                       class="form-control"
                       value="{{ request('q') }}"
                       placeholder="{{ __('البحث عن مشروع') }}">
            </div>

            <div class="col-md-3 mb-2">
                <select name="project_category_id" class="form-control">
                    <option value="">{{ __('جميع التصنيفات') }}</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('project_category_id') == $category->id)>
                            {{ app()->getLocale() === 'ar' ? $category->name_ar : $category->name_en }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">{{ __('جميع الحالات') }}</option>

                    @foreach($statuses as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ $statusLabels[$status] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <button class="btn btn-primary" type="submit">
                    {{ __('بحث') }}
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('اسم المشروع') }}</th>
                        <th>{{ __('التصنيف') }}</th>
                        <th>{{ __('الموقع') }}</th>
                        <th>{{ __('الميزانية') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>

                            <td>
                                {{ app()->getLocale() === 'ar' ? $project->name_ar : $project->name_en }}
                            </td>

                            <td>
                                {{ (app()->getLocale() === 'ar' ? $project->category?->name_ar : $project->category?->name_en) ?? '—' }}
                            </td>

                            <td>{{ $project->location ?? '—' }}</td>
                            <td>{{ $project->budget ?? '—' }}</td>

                            <td>
                                {{ $statusLabels[$project->status] ?? __('غير محدد') }}
                            </td>

                            <td>
                                                            @can('projects.assignments.view')
                                <a href="{{ route('dashboard.projects.assignments.index', $project) }}"
                                class="btn btn-sm btn-info mb-2">
                                    {{ __('توزيع الموظفين') }}
                                </a>
                                                            @endcan
                                @can('projects.update')
                                    <a class="btn btn-sm btn-warning mb-2"
                                       href="{{ route('dashboard.projects.edit', $project) }}">
                                        {{ __('تعديل') }}
                                    </a>
                                @endcan

                                @can('projects.status')
                                    <form method="POST"
                                          action="{{ route('dashboard.projects.status', $project) }}">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status" class="form-control form-control-sm mb-2">
                                            @foreach($statuses as $status)
                                                <option value="{{ $status }}"
                                                    @selected($project->status === $status)>
                                                    {{ $statusLabels[$status] }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button class="btn btn-sm btn-secondary" type="submit">
                                            {{ __('تغيير الحالة') }}
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                {{ __('لا توجد مشاريع') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $projects->links() }}

    </div>
</div>

@endsection