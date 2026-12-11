@extends('layouts.dashboard.index')

@section('title', __('website.project_categories'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap:12px;">
        <div>
            <h1 class="h3 font-weight-bold mb-1">
                {{ __('website.project_categories') }}
            </h1>
            <p class="text-muted mb-0">
                {{ __('website.manage_project_categories_in_sanad') }}
            </p>
        </div>

        @can('project_categories.create')
            <a class="btn btn-primary"
               href="{{ route('dashboard.project-categories.create') }}">
                + {{ __('website.add_category') }}
            </a>
        @endcan
    </div>

    @include('dashboard.pages.roles._messages')

    <div class="card">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('dashboard.project-categories.index') }}"
                  class="row align-items-end mb-3">

                <div class="col-md-5 mb-2">
                    <label for="q">{{ __('website.search') }}</label>
                    <input id="q"
                           name="q"
                           class="form-control"
                           value="{{ $q }}"
                           placeholder="{{ __('website.category_name') }}">
                </div>

                <div class="col-md-3 mb-2">
                    <label for="status">{{ __('website.status') }}</label>
                    <select id="status"
                            name="status"
                            class="form-control">

                        <option value="">
                            {{ __('website.all') }}
                        </option>

                        <option value="active"
                            @selected($status === 'active')>
                            {{ __('website.active') }}
                        </option>

                        <option value="inactive"
                            @selected($status === 'inactive')>
                            {{ __('website.inactive') }}
                        </option>

                    </select>
                </div>

                <div class="col-md-4 mb-2">
                    <button class="btn btn-primary" type="submit">
                        {{ __('website.search_2') }}
                    </button>

                    <a class="btn btn-outline-primary"
                       href="{{ route('dashboard.project-categories.index') }}">
                        {{ __('website.clear_filter') }}
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover" style="text-align:start;">
                    <thead>
                        <tr>
                            <th>{{ __('website.name_in_arabic') }}</th>
                            <th>{{ __('website.name_in_english') }}</th>
                            <th>{{ __('website.description') }}</th>
                            <th>{{ __('website.status') }}</th>
                            <th>{{ __('website.actions') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->name_ar }}</td>

                                <td dir="ltr">
                                    {{ $category->name_en }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($category->description ?? '—', 80) }}
                                </td>

                                <td>
                                    <span class="badge {{ $category->is_active ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $category->is_active ? __('website.active') : __('website.inactive') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap" style="gap:6px;">

                                        @can('project_categories.update')
                                            <a class="btn btn-sm btn-outline-primary"
                                               href="{{ route('dashboard.project-categories.edit', $category) }}">
                                                {{ __('website.edit') }}
                                            </a>
                                        @endcan

                                        @can('project_categories.status')
                                            <form method="POST"
                                                  action="{{ route('dashboard.project-categories.status', $category) }}"
                                                  onsubmit="return confirm(this.dataset.message)"
                                                  data-message="{{ __('هل تريد تغيير حالة هذا التصنيف؟') }}">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="is_active"
                                                       value="{{ $category->is_active ? 0 : 1 }}">

                                                <button type="submit"
                                                        class="btn btn-sm {{ $category->is_active ? 'btn-outline-danger' : 'btn-outline-primary' }}">
                                                    {{ $category->is_active ? __('website.deactivate') : __('website.activate') }}
                                                </button>

                                            </form>
                                        @endcan

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    {{ __('website.no_results') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links('pagination::bootstrap-4') }}

        </div>
    </div>
@endsection